<?php

namespace App\Services;

use App\Repositories\UserRepository;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class ProfileService
{
    protected UserRepository $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function getProfile(): User
    {
        return Auth::user();
    }

    public function updateProfile(array $data): User
    {
        $user = Auth::user();
        
        // Remove password from update if empty
        if (empty($data['password'])) {
            unset($data['password']);
        }
        
        $this->userRepository->updateProfile($user, $data);
        
        return $user->fresh();
    }

    public function uploadAvatar(UploadedFile $file): string
    {
        $user = Auth::user();
        
        // Delete old avatar if exists
        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
        }
        
        // Store new avatar
        $avatarPath = $file->store('avatars', 'public');
        
        // Update user avatar
        $this->userRepository->updateProfile($user, ['avatar' => $avatarPath]);
        
        return Storage::disk('public')->url($avatarPath);
    }

    public function removeAvatar(): bool
    {
        $user = Auth::user();
        
        if ($user->avatar) {
            // Delete file from storage
            Storage::disk('public')->delete($user->avatar);
            
            // Update user record
            $this->userRepository->updateProfile($user, ['avatar' => null]);
            
            return true;
        }
        
        return false;
    }
}