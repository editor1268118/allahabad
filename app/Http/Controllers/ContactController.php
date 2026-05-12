<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactNotification;

class ContactController extends Controller
{
    public function contact(Request $request){
        if($request->method()=="POST"){
                $contact = Contact::create([
                    "name"=>$request->input("name"),
                    "email"=>$request->input("email"),
                    "phone"=>$request->input("phone"),
                    "message"=>$request->input("message")
                ]);
                
                try {
                    Mail::to('thepryj@gmail.com')->send(new ContactNotification($contact));
                } catch (\Exception $e) {
                    // Log the error or handle it as needed
                }
                
                return redirect("contact")->with("success", "Message sent successfully!");
        }else{
            return view('contact');
        }
       
    }
}
