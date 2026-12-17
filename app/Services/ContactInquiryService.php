<?php

namespace App\Services;

use App\Enums\InquiryStatusEnum;
use App\Mail\ContactInquiryReplyMail;
use App\Models\ContactInquiry;
use Illuminate\Support\Facades\Mail;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ContactInquiryService
{
    public function store(array $data): ContactInquiry
    {
        return ContactInquiry::create($data);
    }

    public function getAll(int $perPage = 10): LengthAwarePaginator
    {
        return ContactInquiry::latest()->orderByDesc('id')->paginate($perPage);
    }

    public function reply(ContactInquiry $inquiry, string $replyMessage): ContactInquiry
    {
        Mail::to($inquiry->email)->send(new ContactInquiryReplyMail($inquiry, $replyMessage));

        $inquiry->update([
            'status' => InquiryStatusEnum::REPLIED,
            'admin_reply' => $replyMessage,
            'replied_at' => now(),
        ]);

        return $inquiry->fresh();
    }
}