@extends('errors.layout')

@section('title', __('Too Many Requests'))
@section('code', '429')
@section('message', __('Slow down, guest. You have sent too many requests in a short period. Please wait a moment before trying again.'))
