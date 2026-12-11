<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\Student\UpdateStudentProfileRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $request->user();
        $profile = $user->studentProfile()->firstOrCreate(['user_id' => $user->id]);

        $educationLevels = ['11th Grade', '12th Grade', 'Diploma', 'Undergraduate', 'Graduate / Working'];
        $streams = ['Engineering', 'Medical', 'Commerce', 'Arts', 'Management', 'Computer Applications'];
        $indianStates = [
            'Andhra Pradesh', 'Assam', 'Bihar', 'Chhattisgarh', 'Delhi', 'Goa', 'Gujarat',
            'Haryana', 'Himachal Pradesh', 'Jharkhand', 'Karnataka', 'Kerala', 'Madhya Pradesh',
            'Maharashtra', 'Odisha', 'Punjab', 'Rajasthan', 'Tamil Nadu', 'Telangana',
            'Uttar Pradesh', 'Uttarakhand', 'West Bengal',
        ];

        return view('student.profile', compact(
            'user',
            'profile',
            'educationLevels',
            'streams',
            'indianStates',
        ));
    }

    public function update(UpdateStudentProfileRequest $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validated();

        $userUpdates = array_filter([
            'name' => $validated['name'] ?? null,
            'phone' => $validated['phone'] ?? null,
        ], fn ($value) => $value !== null);

        if (! empty($userUpdates)) {
            $user->update($userUpdates);
        }

        if ($request->hasFile('avatar')) {
            $user->addMediaFromRequest('avatar')->toMediaCollection('avatar');
        }

        $profileData = collect($validated)
            ->except(['name', 'phone', 'avatar'])
            ->all();

        $user->studentProfile()->updateOrCreate(
            ['user_id' => $user->id],
            $profileData,
        );

        return redirect()
            ->route('student.profile.edit')
            ->with('status', 'Your academic and location profile has been updated.');
    }
}
