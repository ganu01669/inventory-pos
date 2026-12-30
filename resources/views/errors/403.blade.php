@extends('errors.layout')

@section('code', '403')
@section('icon', 'bi-shield-lock-fill')
@section('title', 'Access Denied')
@section('message', $exception->getMessage() ?: 'You do not have permission to access this page or perform this action.')
