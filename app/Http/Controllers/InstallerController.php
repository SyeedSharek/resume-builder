<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Artisan;
use App\Models\User;

class InstallerController extends Controller
{
    public function welcome()
    {
        $requirements = [
            'PHP >= 8.3' => version_compare(PHP_VERSION, '8.3.0', '>='),
            'PDO Extension' => extension_loaded('pdo'),
            'BCMath Extension' => extension_loaded('bcmath'),
            'OpenSSL Extension' => extension_loaded('openssl'),
            'Mbstring Extension' => extension_loaded('mbstring'),
            'Tokenizer Extension' => extension_loaded('tokenizer'),
            'Fileinfo Extension' => extension_loaded('fileinfo'),
            'JSON Extension' => extension_loaded('json'),
        ];

        $permissions = [
            'storage/app/' => is_writable(storage_path('app')),
            'storage/framework/' => is_writable(storage_path('framework')),
            'storage/logs/' => is_writable(storage_path('logs')),
            'bootstrap/cache/' => is_writable(base_path('bootstrap/cache')),
        ];

        return view('installer.welcome', compact('requirements', 'permissions'));
    }

    public function install(Request $request)
    {
        // Temporarily change session driver to `array` to avoid session table errors during installation
        config(['session.driver' => 'array']);
        \Log::info('Session driver changed to array');

        // Check system requirements
        $requirements = [
            'PHP >= 8.3' => version_compare(PHP_VERSION, '8.3.0', '>='),
            'PDO Extension' => extension_loaded('pdo'),
            'BCMath Extension' => extension_loaded('bcmath'),
            'OpenSSL Extension' => extension_loaded('openssl'),
            'Mbstring Extension' => extension_loaded('mbstring'),
            'Tokenizer Extension' => extension_loaded('tokenizer'),
            'Fileinfo Extension' => extension_loaded('fileinfo'),
            'JSON Extension' => extension_loaded('json'),
        ];

        $permissions = [
            'storage/app/' => is_writable(storage_path('app')),
            'storage/framework/' => is_writable(storage_path('framework')),
            'storage/logs/' => is_writable(storage_path('logs')),
            'bootstrap/cache/' => is_writable(base_path('bootstrap/cache')),
        ];

        if (in_array(false, $requirements) || in_array(false, $permissions)) {
            return back()->with('error', 'System requirements or directory permissions not satisfied.');
        }

        // Validate form data
        $validated = $request->validate([
            'db_host' => 'required|string',
            'db_port' => 'required|numeric',
            'db_database' => 'required|string',
            'db_username' => 'required|string',
            'db_password' => 'nullable|string',
            'admin_name' => 'required|string|max:255',
            'admin_email' => 'required|email|max:255',
            'admin_password' => 'required|string|min:8|confirmed',
            'mail_host' => 'required|string',
            'mail_port' => 'required|numeric',
            'mail_username' => 'required|string',
            'mail_password' => 'required|string',
            'mail_encryption' => 'required|in:tls,ssl',
        ]);

        \Log::info('Installer form validation passed', $validated);

        try {
            // Create/update .env file
            $this->updateEnvFile($request);

            // Test database connection
            $this->testDatabaseConnection($request);

            // Set the database connection for this request
            config(['database.default' => 'mysql']);
            config(['database.connections.mysql.host' => $request->db_host]);
            config(['database.connections.mysql.port' => $request->db_port]);
            config(['database.connections.mysql.database' => $request->db_database]);
            config(['database.connections.mysql.username' => $request->db_username]);
            config(['database.connections.mysql.password' => $request->db_password]);
            
            DB::purge('mysql');
            DB::reconnect('mysql');

            // Run migrations and seeders
            \Log::info('Disabling foreign key checks');
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            \Log::info('Wiping database');
            Artisan::call('db:wipe', ['--force' => true]);
            \Log::info('Before running migrations');
            Artisan::call('migrate:fresh', ['--seed' => true, '--force' => true]);
            \Log::info('After running migrations');
            \Log::info('Enabling foreign key checks');
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');

            // Create admin user
            User::create([
                'name' => $request->admin_name,
                'email' => $request->admin_email,
                'password' => Hash::make($request->admin_password),
                'is_admin' => 1,
                'email_verified_at' => now(),
            ]);

            // Create installation lock file
            file_put_contents(base_path('installed.lock'), date('Y-m-d H:i:s'));

            return redirect()->route('installer.complete');

        } catch (\Exception $e) {
            \Log::error('Installation failed: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            return back()->with('error', 'Installation failed: ' . $e->getMessage())->withInput();
        }
    }

    public function complete()
    {
        return view('installer.complete');
    }

    private function updateEnvFile(Request $request)
    {
        $envPath = base_path('.env');

        // Create .env from .env.example if it doesn't exist
        if (!file_exists($envPath)) {
            if (file_exists(base_path('.env.example'))) {
                copy(base_path('.env.example'), $envPath);
            } else {
                file_put_contents($envPath, '');
            }
        }

        $envContent = file_get_contents($envPath);

        // Update database settings
        $envContent = $this->updateEnvValue($envContent, 'DB_HOST', $request->db_host);
        $envContent = $this->updateEnvValue($envContent, 'DB_PORT', $request->db_port);
        $envContent = $this->updateEnvValue($envContent, 'DB_DATABASE', $request->db_database);
        $envContent = $this->updateEnvValue($envContent, 'DB_USERNAME', $request->db_username);
        $envContent = $this->updateEnvValue($envContent, 'DB_PASSWORD', $request->db_password);

        // Update mail settings
        $envContent = $this->updateEnvValue($envContent, 'MAIL_HOST', $request->mail_host);
        $envContent = $this->updateEnvValue($envContent, 'MAIL_PORT', $request->mail_port);
        $envContent = $this->updateEnvValue($envContent, 'MAIL_USERNAME', $request->mail_username);
        $envContent = $this->updateEnvValue($envContent, 'MAIL_PASSWORD', $request->mail_password);
        $envContent = $this->updateEnvValue($envContent, 'MAIL_ENCRYPTION', $request->mail_encryption);

        file_put_contents($envPath, $envContent);
    }

    private function updateEnvValue($envContent, $key, $value)
    {
        $value = str_replace('"', '\"', $value);
        $pattern = "/^{$key}=.*/m";

        if (preg_match($pattern, $envContent)) {
            return preg_replace($pattern, "{$key}=\"{$value}\"", $envContent);
        } else {
            return $envContent . "\n{$key}=\"{$value}\"";
        }
    }

    private function testDatabaseConnection(Request $request)
    {
        try {
            // Temporarily set database config
            config([
                'database.connections.test' => [
                    'driver' => 'mysql',
                    'host' => $request->db_host,
                    'port' => $request->db_port,
                    'database' => $request->db_database,
                    'username' => $request->db_username,
                    'password' => $request->db_password,
                    'charset' => 'utf8mb4',
                    'collation' => 'utf8mb4_unicode_ci',
                ]
            ]);

            // Test connection
            DB::connection('test')->getPdo();
            \Log::info('Database connection successful');
        } catch (\Exception $e) {
            \Log::error('Database connection failed', [
                'host' => $request->db_host,
                'port' => $request->db_port,
                'database' => $request->db_database,
                'error' => $e->getMessage()
            ]);
            throw new \Exception('Database connection failed. Please check your database server is running on ' . $request->db_host . ':' . $request->db_port . ' and credentials are correct. Error: ' . $e->getMessage());
        }
    }
}
