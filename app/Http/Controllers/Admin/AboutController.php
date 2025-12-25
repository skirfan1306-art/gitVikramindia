<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutGroupProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class AboutController extends Controller
{
    function showAboutGroupProfile()
    {
        $data = AboutGroupProfile::first();
        return view('admin.about.groupProfile', compact('data'));
    }


    function aboutGroupProfileUpdate(Request $request)
    {
        $data = DB::table('about_group_profile')->where('id', $request->id)->first();

        DB::table('about_group_profile')
            ->where('id', 1)
            ->update([
                'title'           => $request->title,
                'sub_title'       => $request->sub_title,
                'section1_title'  => $request->section1_title,
                'section1_desc'   => $request->section1_desc,
                'section1_img'    => uploadImage($request, 'section1_img', $data->section1_img, 'about'),
                'section2_title'  => $request->section2_title,
                'section2_desc'   => $request->section2_desc,
                'section2_img'    => uploadImage($request, 'section2_img', $data->section2_img, 'about'),
            ]);

        return back()->with('success', 'Updated Successfully');
    }
}
