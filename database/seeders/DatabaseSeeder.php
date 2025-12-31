<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // Disable foreign key checks
        $driver = DB::connection()->getDriverName();
        if ($driver === 'mysql') {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        } elseif ($driver === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = OFF;');
        }

        $this->call([
            // 1. Core System Tables
            PermissionSeeder::class,
            RoleSeeder::class,
            UserSeeder::class,

            // 2. AI Tools & API Keys
            AiToolSeeder::class,
            ApiKeySeeder::class,
            AiQuotaSeeder::class,

            // 3. Revenue & Customers
            RevenueSeeder::class,
            CustomerSeeder::class,

            // 4. Companies & Profiles
            CompanySeeder::class,
            ProfileSeeder::class,
            SocialAccountSeeder::class,

            // 5. Categories & Skills
            CategorySeeder::class,
            SkillSeeder::class,

            // 6. Resume Components
            EducationSeeder::class,
            ExperienceSeeder::class,
            ResumeSeeder::class,
            ProjectSeeder::class,
            CertificateSeeder::class,
            LanguageSeeder::class,
            AchievementSeeder::class,
            ReferenceSeeder::class,
            PublicationSeeder::class,
            VolunteerWorkSeeder::class,

            // 7. Cover Letters & Templates
            CoverLetterSeeder::class,
            ResumeStyleSeeder::class,
            ResumeTemplateSeeder::class,

            // 8. AI Analysis & Suggestions
            AIAnalysisSeeder::class,
            CoverLetterTemplateSeeder::class,
            AIProviderSeeder::class,
            AISuggestionSeeder::class,
            AIRequestLogSeeder::class,
            ResumeScoreSeeder::class,
            ATSScanResultSeeder::class,

            // 9. Job System
            JobTypeSeeder::class,
            SkillRecommendationSeeder::class,
            JobCategorySeeder::class,
            JobListingSeeder::class,
            JobApplicationSeeder::class,
            InterviewSeeder::class,
            OfferSeeder::class,
            SavedJobSeeder::class,

            // 10. Reviews & Bookmarks
            ReviewSeeder::class,
            EmployeeReviewSeeder::class,
            BookmarkSeeder::class,
            IndustrySeeder::class,

            // 11. Learning Platform
            CourseCategorySeeder::class,
            CourseSeeder::class,
            ChapterSeeder::class,
            LessonSeeder::class,
            QuizSeeder::class,
            VideoSeeder::class,
            QuestionSeeder::class,
            AnswerSeeder::class,
            EnrollmentSeeder::class,

            // 12. E-commerce
            CartSeeder::class,
            CertificateIssueSeeder::class,
            ProgressSeeder::class,
            CartItemSeeder::class,
            OrderSeeder::class,
            OrderItemSeeder::class,
            InvoiceSeeder::class,
            PaymentSeeder::class,
            PlanSeeder::class,

            // 13. Content & Marketing
            BlogCategorySeeder::class,
            CouponSeeder::class,
            UserSubscriptionSeeder::class,
            BlogPostSeeder::class,
            DiscountSeeder::class,

            // 14. Communication
            ConversationSeeder::class,
            MessageSeeder::class,
            FAQSeeder::class,

            // 15. Support System
            SupportTicketSeeder::class,
            TutorialSeeder::class,
            NotificationSeeder::class,
            TicketReplySeeder::class,

            // 16. System Settings
            EmailTemplateSeeder::class,
            PageSeeder::class,
            SettingSeeder::class,

            // 17. Analytics & Logs
            ActivityLogSeeder::class,
            ViewSeeder::class,
            DownloadSeeder::class,
            SearchHistorySeeder::class,

            // 18. Additional Content
            SummarySeeder::class,
            CourseEnrollmentSeeder::class,
            TestimonialSeeder::class,
            AboutContentSeeder::class,
            TemplatesPageContentSeeder::class,
            LandingPageContentSeeder::class,
            AssignmentSeeder::class,
            AssignmentSubmissionSeeder::class,
            QuizAttemptSeeder::class,
            CourseReviewSeeder::class,
            DiscussionForumSeeder::class,
            OfferActivitySeeder::class,

            // 19. Security & Preferences
            SecurityLogSeeder::class,
            UserPreferenceSeeder::class,
            HelpArticleSeeder::class,

            // 20. Financial
            PayoutsTableSeeder::class,
            ContactMessageSeeder::class,
            RefundSeeder::class,
        ]);

        // Re-enable foreign key checks
        if ($driver === 'mysql') {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        } elseif ($driver === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = ON;');
        }
    }
}
