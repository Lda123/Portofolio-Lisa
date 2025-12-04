<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use Illuminate\Http\Request;

class CertificateController extends Controller
{
    public function index()
    {
        $certificates = Certificate::orderBy('issue_date', 'desc')->get();
        return view('admin.certificates.index', compact('certificates'));
    }

    public function create()
    {
        return view('admin.certificates.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string',
            'issuer' => 'required|string',
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png',
            'issue_date' => 'required|date',
        ]);

        if ($request->hasFile('file')) {
            $data['file'] = $request->file('file')->store('certificates');
        }

        Certificate::create($data);

        return redirect()->route('admin.certificates.index')->with('success', 'Sertifikat berhasil ditambahkan.');
    }

    public function edit(Certificate $certificate)
    {
        return view('admin.certificates.edit', compact('certificate'));
    }

    public function update(Request $request, Certificate $certificate)
    {
        $data = $request->validate([
            'title' => 'required|string',
            'issuer' => 'required|string',
            'file' => 'nullable|file|mimes:pdf,jpg,jpeg,png',
            'issue_date' => 'required|date',
        ]);

        if ($request->hasFile('file')) {
            $data['file'] = $request->file('file')->store('certificates');
        }

        $certificate->update($data);

        return redirect()->route('admin.certificates.index')->with('success', 'Sertifikat berhasil diperbarui.');
    }

    public function destroy(Certificate $certificate)
    {
        $certificate->delete();
        return back()->with('success', 'Sertifikat berhasil dihapus.');
    }
}
