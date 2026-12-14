<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactMail;


class PublicController extends Controller
{
    public  $users = [
        ['name' => 'Paolo', 'surname' => 'Gilardi', 'role' => 'Developer'],
        ['name' => 'Mario', 'surname' => 'Rossi', 'role' => 'Designer'],
        ['name' => 'Luca', 'surname' => 'Verdi', 'role' => 'Manager']
    ];
    public function homepage()
    {
        return view('welcome');
    }

    public function aboutUs()
    {

        return view('about-us', ['users' => $this->users]);
    }

    public  function aboutUsDetail(string $name)
    {

        foreach ($this->users as $user) {
            if ($name === $user['name']) {
                return view('about-us-detail', ['user' => $user]);
            }
        }
    }
    public function contacts()
    {
        return view('contacts');
    }
    
    public function contactUs(Request $request)
    {
        $user = $request->input('user');
        $email = $request->input('email');
        $message = $request->input('message');
        $userData = compact('user', 'email', 'message');

        try {
            Mail::to($email)->send(new ContactMail($userData));
        } catch (\Exception $e) {
            return redirect()->route('homepage')->with('emailError', 'Si è verificato un errore durante l\'invio dell\'email. Riprova più tardi.');
        }
        return redirect(route('homepage'))->with('emailSent', 'Grazie per averci contattato! Ti risponderemo al più presto.');
}
}