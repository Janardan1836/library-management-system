<?php

namespace App\Mail;

use App\Models\UserBook;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BookRequestedMail extends Mailable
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
            ->subject('New Book Request — ' . $this->userBook->book->title)
            ->view('emails.book-requested');
    }
}
