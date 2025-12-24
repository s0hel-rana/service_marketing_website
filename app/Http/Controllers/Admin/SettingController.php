<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class SettingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function homeCreate()
    {
        return view('admin.setting.home');
    }
    public function homeStore(Request $request)
    {
        $settings =  $request->settings;
        foreach($settings as $key=>$value){
            if($key == 'about_image' && $request->hasFile('settings.about_image')){
                $image = $settings['about_image'];
                $value = getFileNameAfterImageUpload($image);
            }
            if($key == 'one_image' && $request->hasFile('settings.one_image')){
                $image = $settings['one_image'];
                $value = getFileNameAfterImageUpload($image);
            }
            if($key == 'two_image' && $request->hasFile('settings.two_image')){
                $image = $settings['two_image'];
                $value = getFileNameAfterImageUpload($image);
            }
            if($key == 'three_image' && $request->hasFile('settings.three_image')){
                $image = $settings['three_image'];
                $value = getFileNameAfterImageUpload($image);
            }
            if($key == 'four_image' && $request->hasFile('settings.four_image')){
                $image = $settings['four_image'];
                $value = getFileNameAfterImageUpload($image);
            }
            if($key == 'five_image' && $request->hasFile('settings.five_image')){
                $image = $settings['five_image'];
                $value = getFileNameAfterImageUpload($image);
            }
            if($key == 'ai_image' && $request->hasFile('settings.ai_image')){
                $image = $settings['ai_image'];
                $value = getFileNameAfterImageUpload($image);
            }
            if($key == 'video_thumbnail' && $request->hasFile('settings.video_thumbnail')){
                $image = $settings['video_thumbnail'];
                $value = getFileNameAfterImageUpload($image);
            }
            storeValue($key, $value);
        }
        return redirect()->back()->withSuccess('Updated Successfully');
    }
    public function aboutCreate()
    {
        return view('admin.setting.about_us');
    }
    public function aboutStore(Request $request)
    {
        $settings =  $request->settings;
        foreach($settings as $key=>$value){

            if($key == 'about_banner' && $request->hasFile('settings.about_banner')){
                $image = $settings['about_banner'];
                $value = getFileNameAfterImageUpload($image);
            }
            if($key == 'aboutTeam_image' && $request->hasFile('settings.aboutTeam_image')){
                $image = $settings['aboutTeam_image'];
                $value = getFileNameAfterImageUpload($image);
            }
            if($key == 'customer_image' && $request->hasFile('settings.customer_image')){
                $image = $settings['customer_image'];
                $value = getFileNameAfterImageUpload($image);
            }
            if($key == 'story_image' && $request->hasFile('settings.story_image')){
                $image = $settings['story_image'];
                $value = getFileNameAfterImageUpload($image);
            }
            storeValue($key, $value);
        }
        return redirect()->back()->withSuccess('Updated Successfully');
    }

    public function bannerCreate()
    {
        return view('admin.setting.banner');
    }
    public function bannerStore(Request $request)
    {
        $settings =  $request->settings;
        foreach($settings as $key=>$value){

            if($key == 'service_banner' && $request->hasFile('settings.service_banner')){
                $image = $settings['service_banner'];
                $value = getFileNameAfterImageUpload($image);
            }
            if($key == 'serdetails_banner' && $request->hasFile('settings.serdetails_banner')){
                $image = $settings['serdetails_banner'];
                $value = getFileNameAfterImageUpload($image);
            }
            if($key == 'case_banner' && $request->hasFile('settings.case_banner')){
                $image = $settings['case_banner'];
                $value = getFileNameAfterImageUpload($image);
            }
            if($key == 'casedetails_banner' && $request->hasFile('settings.casedetails_banner')){
                $image = $settings['casedetails_banner'];
                $value = getFileNameAfterImageUpload($image);
            }
            if($key == 'blog_banner' && $request->hasFile('settings.blog_banner')){
                $image = $settings['blog_banner'];
                $value = getFileNameAfterImageUpload($image);
            }
            if($key == 'blogdetails_banner' && $request->hasFile('settings.blogdetails_banner')){
                $image = $settings['blogdetails_banner'];
                $value = getFileNameAfterImageUpload($image);
            }
            if($key == 'contact_banner' && $request->hasFile('settings.contact_banner')){
                $image = $settings['contact_banner'];
                $value = getFileNameAfterImageUpload($image);
            }
            storeValue($key, $value);
        }
        return redirect()->back()->withSuccess('Updated Successfully');
    }


    public function commonCreate()
    {
        return view('admin.setting.common');
    }
    public function commonStore(Request $request)
    {
        $settings =  $request->settings;
        foreach($settings as $key=>$value){

            if($key == 'web_logo' && $request->hasFile('settings.web_logo')){
                $image = $settings['web_logo'];
                $value = getFileNameAfterImageUpload($image);
            }
            if($key == 'popup_image' && $request->hasFile('settings.popup_image')){
                $image = $settings['popup_image'];
                $value = getFileNameAfterImageUpload($image);
            }
            storeValue($key, $value);
        }
        return redirect()->back()->withSuccess('Updated Successfully');
    }

    public function footerCreate()
    {
        return view('admin.setting.footer');
    }

    public function footerStore(Request $request)
    {
        $settings =  $request->settings;
        foreach($settings as $key=>$value){
            storeValue($key, $value);
        }
        return redirect()->back()->withSuccess('Updated Successfully');
    }
}
