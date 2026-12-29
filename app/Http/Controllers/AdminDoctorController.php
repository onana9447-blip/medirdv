<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Specialty;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;

class AdminDoctorController extends Controller
{
    public function index()
    {
        $doctors = Doctor::with(['user', 'specialty'])->withCount('appointments')->orderByDesc('id')->paginate(15);

        return view('admin.doctors.index', compact('doctors'));
    }

    public function create()
    {
        return view('admin.doctors.create', [
            'doctor' => new Doctor(['is_active' => true, 'consultation_fee' => 250, 'experience_years' => 0]),
            'specialties' => Specialty::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $photoPath = $request->hasFile('photo')
            ? $request->file('photo')->store('doctors', 'public')
            : null;

        DB::transaction(function () use ($data, $photoPath) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => 'doctor',
                'phone' => $data['phone'] ?? null,
            ]);

            $doctor = Doctor::create([
                'user_id' => $user->id,
                'specialty_id' => $data['specialty_id'],
                'photo_path' => $photoPath,
                'clinic_address' => $data['clinic_address'],
                'bio' => $data['bio'] ?? null,
                'consultation_fee' => $data['consultation_fee'],
                'experience_years' => $data['experience_years'],
                'is_active' => $data['is_active'],
            ]);

            foreach ([1, 2, 3, 4, 5] as $day) {
                $doctor->availabilities()->create([
                    'day_of_week' => $day,
                    'start_time' => '09:00',
                    'end_time' => '17:00',
                    'slot_duration' => 30,
                    'available_on' => null,
                    'is_available' => true,
                ]);
            }
        });

        return redirect()->route('admin.doctors.index')->with('status', 'Médecin ajouté. Il peut se connecter avec son adresse email et le mot de passe définis.');
    }

    public function edit(Doctor $doctor)
    {
        $doctor->load(['user', 'specialty']);

        return view('admin.doctors.edit', [
            'doctor' => $doctor,
            'specialties' => Specialty::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Doctor $doctor)
    {
        $doctor->load('user');
        $data = $this->validated($request, $doctor);
        $previousPhoto = $doctor->photo_path;
        $newPhoto = $request->hasFile('photo')
            ? $request->file('photo')->store('doctors', 'public')
            : null;

        DB::transaction(function () use ($data, $doctor, $newPhoto) {
            $userData = [
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
            ];
            if (! empty($data['password'])) {
                $userData['password'] = Hash::make($data['password']);
            }
            $doctor->user->update($userData);

            $doctor->update([
                'specialty_id' => $data['specialty_id'],
                'photo_path' => $newPhoto ?? $doctor->photo_path,
                'clinic_address' => $data['clinic_address'],
                'bio' => $data['bio'] ?? null,
                'consultation_fee' => $data['consultation_fee'],
                'experience_years' => $data['experience_years'],
                'is_active' => $data['is_active'],
            ]);
        });

        if ($newPhoto && $previousPhoto && $previousPhoto !== $newPhoto) {
            Storage::disk('public')->delete($previousPhoto);
        }

        return redirect()->route('admin.doctors.index')->with('status', 'Fiche du médecin mise à jour.');
    }

    public function toggle(Doctor $doctor)
    {
        $doctor->update(['is_active' => ! $doctor->is_active]);

        return back()->with('status', $doctor->is_active
            ? 'Médecin activé : sa fiche est de nouveau visible dans l’annuaire.'
            : 'Médecin désactivé : sa fiche n’est plus proposée aux patients.');
    }

    private function validated(Request $request, ?Doctor $doctor = null): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique(User::class)->ignore($doctor?->user_id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'specialty_id' => ['required', 'exists:specialties,id'],
            'clinic_address' => ['required', 'string', 'max:255'],
            'consultation_fee' => ['required', 'numeric', 'min:0', 'max:999999'],
            'experience_years' => ['required', 'integer', 'min:0', 'max:80'],
            'bio' => ['nullable', 'string', 'max:5000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'password' => $doctor
                ? ['nullable', 'confirmed', Rules\Password::defaults()]
                : ['required', 'confirmed', Rules\Password::defaults()],
        ];

        $data = $request->validate($rules, [
            'email.unique' => 'Cette adresse email est déjà utilisée par un autre compte.',
            'specialty_id.exists' => 'Choisissez une spécialité valide.',
            'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
            'photo.image' => 'La photo doit être une image valide.',
            'photo.mimes' => 'La photo doit être au format JPG, PNG ou WebP.',
            'photo.max' => 'La photo ne doit pas dépasser 2 Mo.',
            'photo.uploaded' => 'La photo n’a pas pu être envoyée (fichier trop lourd ou erreur serveur).',
        ]);

        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
