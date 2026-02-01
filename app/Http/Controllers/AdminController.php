<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Room;
use App\Models\Gallery;
use App\Models\Contact;
use App\Notifications\SendEmailNotification;




use Carbon\Traits\Timestamp;
use Illuminate\Support\Facades\Notification;

use function League\Flysystem\InMemory\time;

class AdminController extends Controller
{
    public function home()
    {
        $room = Room::all();
        $gallary = Gallery::all();
        return view('home.index', compact('room', 'gallary'));
    }
    public function index()
    {
        if (Auth::check()) {

            $usertype = Auth::user()->role;

            if ($usertype === 'customer') {
                $room = Room::all();
                $gallary = Gallery::all();


                return view('home.index', compact('room', 'gallary'));
            } elseif ($usertype === 'admin') {
                return view('admin.index');
            } else {
                return redirect()->back();
            }
        }
    }

    public function create_room()
    {

        return view('admin.create_room');
    }

    public function add_room(Request $request)
    {
        $data = new Room();

        $data->room_title = $request->title;
        $data->price = $request->price;
        $data->description = $request->description;
        $data->room_type = $request->type;
        $data->wifi = $request->wifi;

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imagename = \time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('room'), $imagename);
            $data->image = $imagename;
        }

        $data->save();

        return redirect()->back();
    }

    public function view_room()
    {
        $data = Room::all();
        return view('admin.view_room', compact('data'));
    }
    public function room_delete($id)
    {
        $data = Room::find($id);
        $data->delete();
        return redirect()->back();
    }

    public function room_update($id)
    {
        $data = Room::find($id);
        return view('admin.room_update', compact('data'));
    }
    public function edit_room(Request $request, $id)
    {
        $data = Room::find($id);

        $data->room_title = $request->title;
        $data->price = $request->price;
        $data->description = $request->description;
        $data->room_type = $request->type;
        $data->wifi = $request->wifi;

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imagename = \time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('room'), $imagename);
            $data->image = $imagename;
        }

        $data->save();

        return redirect()->back();
    }



    
    public function view_gallery()
    {

        $data = Gallery::all();
        return view('admin.gallery', compact('data'));
    }
    public function upload_gallery(Request $request)
    {
        $data = new Gallery();

        if ($request->hasFile('file')) {
            $image = $request->file('file');
            $imagename = \time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('gallery'), $imagename);
            $data->image = $imagename;
        }

        $data->save();

        return redirect()->back();
    }
    public function delete_gallery($id)
    {
        $data = Gallery::find($id);
        $data->delete();
        return redirect()->back();
    }




    public function all_message()
    {
        $message = Contact::all();
        return view('admin.all_message', compact('message'));
    }

    public function send_mail($id)

    {
        $data = Contact::find($id);
        return view('admin.send_mail', compact('data'));
    }
    public function mail(Request $request, $id)
    {
        $data = Contact::find($id);
        $details = [

            'greeting' => $request->greeting,
            'body' => $request->body,
            'action_text' => $request->action_text,
            'action_url' => $request->action_url,
            'endline' => $request->endline,



        ];
        Notification::send($data,new SendEmailNotification($details));
        return redirect()->back();
    }
}
