<?php

use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Http\UploadedFile;


function getTimeByFormat($time, $format = 'g:i:s A')
{
    if (!$time) {
        return '-';
    }
    return Carbon::parse($time)->format($format);
}

function bladeIcon($type)
{
    switch ($type) {
        case 'barcode':
            echo '<i class="fa fa-barcode" aria-hidden="true"></i>';
            break;
        case 'add':
            echo '<i class="fas fa-plus"></i>';
            break;
        case 'show':
            echo '<i class="fas fa-eye"></i>';
            break;
        case 'edit':
            echo '<i class="fas fa-edit"></i>';
            break;
        case 'delete':
            echo '<i class="fas fa-trash"></i>';
            break;
        case 'active':
            echo '<i class="fas fa-thumbs-up"></i>';
            break;
        case 'inactive':
            echo '<i class="fas fa-thumbs-down"></i>';
            break;
        case 'print':
            echo '<i class="icon fa fa-print"></i>';
            break;
        case 'approve':
        case 'accept':
            echo '<i class="fas fa-check-circle"></i>';
            break;
        case 'deliver':
            echo '<i class="fas fa-check-square"></i>';
            break;
        case 'hold':
            echo '<i class="fas fa-pause"></i>';
            break;
        case 'cancel':
            echo '<i class="far fa-window-close"></i>';
            break;
        case 'picked':
            echo '<i class="fas fa-people-carry"></i>';
            break;
    }
}

//function successRedirect($message, $route){
//    Toastr::success($message);
//    return redirect()->route($route);
//}
//
//function failureRedirect($message, $route){
//    Toastr::error($message);
//    return redirect()->route($route);
//}
//
function showStatus($status)
{
    switch ($status) {
        case 'seen':
            return '<span class="badge badge-success">' . ucfirst($status) . '</span>';
        case 'unseen':
            return '<span class="badge badge-info">' . ucfirst($status) . '</span>';
        case 'picked':
            return '<span class="badge badge-primary">' . ucfirst($status) . '</span>';
        case 'accepted':
        case 'return':
            return '<span class="badge badge-light-danger">' . ucfirst($status) . '</span>';
        case 'inactive':
            return '<span class="btn btn-danger btn-sm">' . ucfirst($status) . '</span>';
        case 'pending':
            return '<span class="badge badge-warning">Pending</span>';
        case 'hold':
            return '<span class="badge badge-light-warning">Hold</span>';
        case 'enable':
            return '<span class="badge badge-glow badge-success">Enable</span>';
        case 'active':
            return '<span class="btn btn-success btn-sm">Active</span>';
        case 'disable':
            return '<span class="badge badge-glow badge-warning">Disable</span>';

    }
}

//Api Function
function send_error($message, $errors = [], $code = 404)
{
    $response = [
        'status' => false,
        'message' => $message
    ];
    !empty($errors) ? $response['errors'] = $errors : null;
    return response()->json($response, $code);
}

// function send_response($message, $data = [], $code)
// {
//     $response = [
//         'status' => true,
//         'message' => $message,
//         'data' => $data
//     ];
//     return response()->json($response, $code);
// }

function authUserBusiness(bool $get_id = false)
{
    if (!$get_id) {
        return auth()->user()->business;
    }
    return auth()->user()->business_id;
}

function authUser(bool $get_id = false)
{
    if (!$get_id) {
        return auth()->user();
    }
    return auth()->user()->id;
}


function getDatesArrayFromDateRange(string $date_range)
{
    if (str_contains($date_range, ' to ')) {
        return explode(' to ', $date_range);
    }
    return [$date_range, $date_range];
}

function numberFormat($number, $decimals = 0)
{
    if (strpos($number, '.') != null) {
        $decimalNumbers = substr($number, strpos($number, '.'));
        $decimalNumbers = substr($decimalNumbers, 1, $decimals);
    } else {
        $decimalNumbers = 0;
        for ($i = 2; $i <= $decimals; $i++) {
            $decimalNumbers = $decimalNumbers . '0';
        }
    }


    $number = (int)$number;
    $number = strrev($number);  // reverse

    $n = '';
    $stringlength = strlen($number);

    for ($i = 0; $i < $stringlength; $i++) {
        // from digit 3, every 2 digit () add comma
        if ($i == 2 || ($i > 2 && $i % 2 == 0)) $n = $n . $number[$i] . ',';
        else $n = $n . $number[$i];
    }

    $number = $n;
    $number = strrev($number); // reverse

    ($decimals != 0) ? $number = $number . '.' . $decimalNumbers : $number;
    if ($number[0] == ',') $number = substr_replace($number, '', 0, 1);
    if ($number[1] == ',' && $number[0] == '-') $number = substr_replace($number, '', 1, 1);

    return $number;
}

function addImage($data,UploadedFile $image)
{
    \App\Models\Image::create([
        'image' => getFileNameAfterImageUpload($image),
        'model_type' => get_class($data),
        'model_id' => $data->id,
    ]);
}

function getFileNameAfterImageUpload(UploadedFile $image){
    $filename = null;
    $filename = date('Ymdmhs').uniqid() . '.' . $image->getClientOriginalExtension();
    $image->move(public_path('/uploads'), $filename);
    return $filename;
}

function estimateReadingTime($content, $wordsPerMinute = 200) {
    $wordCount = str_word_count(strip_tags($content));
    return ceil($wordCount / $wordsPerMinute);
}





