<?php

namespace App\Exports;

use App\Models\Teacher;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class TeachersExport implements FromCollection, WithHeadings
{
    protected $search;

    public function __construct($search = null)
    {
        $this->search = $search;
    }

    public function collection()
    {
        $query = Teacher::query();

        if ($this->search) {
            $query->where(function($q) {
                $q->where('first_name', 'like', "%{$this->search}%")
                  ->orWhere('last_name', 'like', "%{$this->search}%")
                  ->orWhere('email', 'like', "%{$this->search}%");
            });
        }

        $teachers = $query->get();

        return $teachers->map(function($teacher) {
            return [
                'First Name' => $teacher->first_name,
                'Last Name' => $teacher->last_name,
                'Email' => $teacher->email,
                'Phone' => $teacher->phone,
                'Qualification' => $teacher->qualification,
                'Hire Date' => $teacher->hire_date,
            ];
        });
    }

    public function headings(): array
    {
        return ['First Name', 'Last Name', 'Email', 'Phone', 'Qualification', 'Hire Date'];
    }
}
