@extends('errors.layout')

@section('title', __('Access Forbidden'))
@section('code', '403')
@section('message', __($exception->getMessage() ?: 'This area is reserved for authorized personnel only. Please contact management if you believe this is an error.'))
