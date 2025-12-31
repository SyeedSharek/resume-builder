<?php

namespace App\Exports;

use App\Models\Course;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class CoursesExport implements FromCollection, WithHeadings
{
    protected $courses;

    public function __construct($courses)
    {
        $this->courses = $courses;
    }

    public function collection()
    {
        return $this->courses;
    }

    public function headings(): array
    {
        return [
            'ID',
            'Title',
            'Category',
            'Level',
            'Price',
            'Discount Price',
            'Is Published',
            'Enrollments',
            'Rating',
            'Created At',
            'Updated At',
        ];
    }
}