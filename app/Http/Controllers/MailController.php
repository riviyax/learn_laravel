<?php

namespace App\Http\Controllers;

use App\Mail\TestMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;

class MailController extends Controller
{
    function sendTestMail(){
        Mail::to('rivithabinidu@gmail.com')->send(new TestMail());

        return "Mail Send Successfully";
    }
}
