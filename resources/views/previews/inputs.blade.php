
@extends('layouts.dashboard')

@section('title', 'Form Components')

@section('page-title', 'Form Components')

@section('content')

    <section class="rounded-xl bg-white p-6 shadow-sm">

        <div class="grid gap-6 md:grid-cols-2">

            <x-forms.input
                name="title"
                label="Project Title"
                placeholder="Enter project title"
                :required="true"
            />

            <x-forms.input
                name="email"
                label="Email Address"
                type="email"
                icon="mail"
                placeholder="Enter your email"
            />

            <x-forms.input
                name="password"
                label="Password"
                type="password"
                icon="lock-keyhole"
                placeholder="Enter your password"
            />

            <x-forms.input
                name="views_count"
                label="Views Count"
                type="number"
                min="0"
                value="0"
            />

            <x-forms.input
                name="website"
                label="Website"
                type="url"
                placeholder="https://example.com"
            />

            <x-forms.input
                name="completion_date"
                label="Completion Date"
                type="date"
            />

        </div>

    </section>

    <section class="mt-6 space-y-6 rounded-xl
                    bg-white p-6 shadow-sm">

        <h2 class="text-lg font-semibold text-slate-900">
            Textarea Components
        </h2>

        <x-forms.textarea
            name="bio"
            label="Professional Biography"
            placeholder="Write a brief introduction about yourself..."
            :rows="4"
        />

        <x-forms.textarea
            name="description"
            label="Project Description"
            placeholder="Describe your project..."
            :rows="6"
            :required="true"
        />

        <x-forms.textarea
            name="summary"
            label="Project Summary"
            placeholder="Enter a short summary..."
            :rows="3"
            maxlength="500"
        />

    </section>


@endsection
