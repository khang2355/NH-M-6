<?php

namespace App\Http\Controllers;

use App\Models\Contact;

class QuanLyLienHeController extends Controller
{
    public function danhSach()
    {
        $contacts = Contact::latest()->paginate(10);

        return view('admin.lien_he.danh_sach', compact('contacts'));
    }

    public function xoa(Contact $contact)
    {
        $contact->delete();

        return back()->with('success', 'Da xoa lien he.');
    }
}
