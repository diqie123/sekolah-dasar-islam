<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;

class ContactMessageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $contactMessages = ContactMessage::query()
            ->latest('id')
            ->paginate(15);

        return view('admin.contact-messages.index', compact('contactMessages'));
    }

    public function markAllRead()
    {
        ContactMessage::query()
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return redirect()->back()->with('status', 'Semua pesan kontak sudah ditandai sebagai dibaca.');
    }

    /**
     * Show the form for creating a new resource.
     */
    /**
     * Display the specified resource.
     */
    public function show(ContactMessage $contactMessage)
    {
        if (! $contactMessage->read_at) {
            $contactMessage->forceFill(['read_at' => now()])->save();
        }

        return view('admin.contact-messages.show', compact('contactMessage'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ContactMessage $contactMessage)
    {
        $contactMessage->delete();

        return redirect()->route('admin.contact-messages.index');
    }
}
