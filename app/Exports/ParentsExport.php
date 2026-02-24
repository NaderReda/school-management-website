<?php

namespace App\Exports;

use App\Models\ParentModel;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ParentsExport implements FromCollection, WithHeadings
{
    protected $search;

    public function __construct($search = null)
    {
        $this->search = $search;
    }

    public function collection()
    {
        $query = ParentModel::query();

        if ($this->search) {
            $query->where(function($q) {
                $q->where('first_name', 'like', "%{$this->search}%")
                  ->orWhere('last_name', 'like', "%{$this->search}%")
                  ->orWhere('email', 'like', "%{$this->search}%")
                  ->orWhere('phone', 'like', "%{$this->search}%");
            });
        }

        $parents = $query->get();

        return $parents->map(function($parent) {
            return [
                'First Name' => $parent->first_name,
                'Last Name' => $parent->last_name,
                'Email' => $parent->email,
                'Phone' => $parent->phone,
                'Occupation' => $parent->occupation,
                'Relationship' => $parent->relationship,
            ];
        });
    }

    public function headings(): array
    {
        return ['First Name', 'Last Name', 'Email', 'Phone', 'Occupation', 'Relationship'];
    }
}
