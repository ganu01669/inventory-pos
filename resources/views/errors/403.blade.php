@extends('errors.layout')

@section('code', '403')
@section('icon', 'bi-shield-lock-fill')
@section('title', __('Access Denied'))
@section('message', $exception->getMessage() ?: __('You do not have permission to access this page or perform this action.'))
