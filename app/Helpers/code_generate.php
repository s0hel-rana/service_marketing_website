<?php

use Illuminate\Support\Str;

function duplicateFoundByColumn($model, $column_name, $value)
{
    return $model::where($column_name, $value)->exists();
}
function generateRandomCode($prefix,$length){
    if ($length > 0){
        return $prefix.'-'.Str::random($length);
    }else{
        return $prefix;
    }
}

function generateRandomCodeWithDuplicateCheck($prefix,$length, $model, $column_name) :string
{
    $code = generateRandomCode($prefix,$length);
    if (duplicateFoundByColumn($model, $column_name, $code)){
        generateRandomCodeWithDuplicateCheck($prefix,$length,  $model, $column_name);
    }
    return strtoupper($code);
}
