<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    /**
     * Tentang RumahCraft (About Us).
     */
    public function about(): View
    {
        return view('pages.about');
    }

    /**
     * Kerjasama & Pemasangan Iklan (Advertise).
     */
    public function advertise(): View
    {
        return view('pages.advertise');
    }

    /**
     * Ketentuan Penggunaan (Terms of Use).
     */
    public function terms(): View
    {
        return view('pages.terms');
    }

    /**
     * Kebijakan Data Pribadi & Privasi (Privacy Policy).
     */
    public function privacy(): View
    {
        return view('pages.privacy');
    }

    /**
     * Pedoman Pemberitaan Media Siber.
     */
    public function cyberGuidelines(): View
    {
        return view('pages.cyber_guidelines');
    }

    /**
     * Peluang Karir & Kontributor Teknis (Career).
     */
    public function career(): View
    {
        return view('pages.career');
    }

    /**
     * Hubungi Tim Redaksi (Contact Us).
     */
    public function contact(): View
    {
        return view('pages.contact');
    }

    /**
     * Tangani pengiriman formulir pesan kontak.
     */
    public function submitContact(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'subject' => ['required', 'string', 'max:200'],
            'message' => ['required', 'string', 'max:2000'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'subject.required' => 'Subjek pertanyaan wajib diisi.',
            'message.required' => 'Pesan atau pertanyaan teknis wajib diisi.',
        ]);

        return redirect()->route('pages.contact')
            ->with('success', 'Pesan Anda berhasil terkirim ke Redaksi RumahCraft. Tim teknis kami akan merespons melalui email maksimal 1x24 jam kerja.');
    }
}
