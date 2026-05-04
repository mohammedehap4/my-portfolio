<?php

namespace App\Http\Controllers;
use App\Models\Contact;
use Illuminate\Http\Request; 
use App\Mail\ContactNotification; // تأكد من وجود هذا السطر في الأعلى  
use Illuminate\Support\Facades\DB;


class ContactController extends Controller
{
    // 
    public function index() {
    $messages = \App\Models\Contact::latest()->get();
    
    return view('admin.messages', compact('messages'));
} 
    public function send(Request $request)
{
    $data = $request->validate([
        'name' => 'required',
        'email' => 'required|email',
        'service' => 'required',
        'message' => 'required',
    ]);

    Contact::create($data);    

    return back()->with('success', 'شكراً لتواصلك! سنقوم بالرد عليك في أقرب وقت.');
} 
public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'email' => 'required|email',
        'service' => 'required',
        'message' => 'required',
    ]);

    DB::table('contacts')->insert([
        'name' => $request->name,
        'email' => $request->email,
        'service' => $request->service,
        'message' => $request->message,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    return back()->with('success', 'تم إرسال رسالتك بنجاح!');
} 
public function destroy($id)
{
    $message = \App\Models\Contact::findOrFail($id);
    
      
    $message->delete();

          
    return back()->with('success', 'تم حذف الرسالة بنجاح');
}
}
