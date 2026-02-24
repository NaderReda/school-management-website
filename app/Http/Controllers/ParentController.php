<?php

namespace App\Http\Controllers;

use App\Models\ParentModel;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ParentsExport;
use Dompdf\Dompdf;
use Dompdf\Options;

class ParentController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        
        $query = ParentModel::query();
        
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }
        
        $parents = $query->paginate(10);
        
        return view('parents.index', compact('parents'));
    }

    public function exportExcel(Request $request)
    {
        return Excel::download(new ParentsExport($request->get('search')), 'parents.xlsx');
    }
    
    public function exportPdf(Request $request)
    {
        $search = $request->get('search');
        
        $query = ParentModel::query();
        
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }
        
        $parents = $query->get();
        
        $options = new Options();
        $options->set('defaultFont', 'Arial');
        $dompdf = new Dompdf($options);
        
        $html = view('parents.pdf', compact('parents'))->render();
        
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        
        return $dompdf->stream('parents.pdf');
    }

    public function create()
    {
        return view('parents.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:parents,email',
            'phone' => 'required|string|max:20',
            'occupation' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'relationship' => 'required|string|max:50',
        ]);

        ParentModel::create($validated);
        return redirect()->route('parents.index')->with('success', 'Parent created successfully');
    }

    public function show(ParentModel $parent)
    {
        $parent->load('students');
        return view('parents.show', compact('parent'));
    }

    public function edit(ParentModel $parent)
    {
        return view('parents.edit', compact('parent'));
    }

    public function update(Request $request, ParentModel $parent)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:parents,email,' . $parent->id,
            'phone' => 'required|string|max:20',
            'occupation' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'relationship' => 'required|string|max:50',
        ]);

        $parent->update($validated);
        return redirect()->route('parents.index')->with('success', 'Parent updated successfully');
    }

    public function destroy(ParentModel $parent)
    {
        $parent->delete();
        return redirect()->route('parents.index')->with('success', 'Parent deleted successfully');
    }
}
