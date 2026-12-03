<?php

namespace App\Filament\Trainee\Pages\Auth;

use App\Models\Trainee;
use App\Models\User;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Auth\Pages\Register as BaseRegister;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

/**
 * Trainee self-registration. Creates a pending User + Trainee profile.
 */
class TraineeRegister extends BaseRegister
{
    public function getSubheading(): string|Htmlable|null
    {
        return null;
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            $this->getNameFormComponent(),
            $this->getEmailFormComponent(),
            $this->getPasswordFormComponent(),
            $this->getPasswordConfirmationFormComponent(),

            TextInput::make('university_id')
                ->label(__('الرقم الجامعي / University ID'))
                ->required()
                ->maxLength(255),

            TextInput::make('major')
                ->label(__('التخصص / Major'))
                ->placeholder('e.g., Computer Science')
                ->required()
                ->maxLength(255),

            TextInput::make('phone')
                ->label(__('رقم الجوال / Phone Number'))
                ->tel()
                ->required()
                ->maxLength(255),
        ]);
    }

    /**
     * Persists a User (approval_status stays at the Pending DB default) and a Trainee profile.
     */
    protected function handleRegistration(array $data): Model
    {
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        $user->assignRole('Trainee');

        Trainee::create([
            'user_id' => $user->id,
            'name' => $data['name'],
            'email' => $data['email'],
            'university_id' => $data['university_id'],
            'major' => $data['major'],
            'phone' => $data['phone'],
            'status' => 'Pending',
        ]);

        return $user;
    }

    protected function getRedirectUrl(): string
    {
        return route('pending-approval');
    }
}
