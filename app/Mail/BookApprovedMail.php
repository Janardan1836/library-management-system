<?php

namespace App\Mail;

use App\Models\UserBook;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BookApprovedMail extends Mailable
{
    use Queueable, SerializesModels;

    public UserBook $userBook;

    public function __construct(UserBook $userBook)
    {
        $this->userBook = $userBook;
    }

    public function build(): static
    {
        return $this
            ->subject('Your Book Request Has Been Approved — ' . $this->userBook->book->title)
            ->view('emails.book-approved');
    }
}
