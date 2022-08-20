<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Event;
use App\Models\Sermon;
use Illuminate\Http\Request;
use TCG\Voyager\Models\Post;

class PagesController extends Controller
{
    //

    public function index() {
        $posts = Post::get();
        $events = Event::latest()->paginate(3);
        return view('welcome', compact(['posts', 'events']));
    }
    public function aboutUs(){
        return view('pages.about');
    }

    public function sermon(){
        $sermons = Sermon::latest()->get();
        return view('pages.sermon', compact(['sermons']));
    }

    public function contactUs(){
        return view('pages.contact');
    }

    public function event(){
        $events = Event::latest()->get();

        return view('pages.event', compact(['events']));
    }


    public function eventDetails(Event $event){
        // return $event;
        return view('pages.event-details', compact(['event']));
    }

    public function blog(){
        $blogs = Post::latest()->get();
        return view('pages.blog', compact(['blogs']));
    }

    public function blogDetails(){

    }


    public function contact(Request $request){
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'message' => 'required|min:20|string'
        ]);

        // $contact = new Contact();
        // $contact-
        $contact = Contact::create($request->all());
        if($contact){
            return redirect()->route('welcome');
        }
    }
}
