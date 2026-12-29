<?php

namespace Tests\Feature;

use App\Models\Doctor;
use App\Models\Specialty;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminDoctorTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private Specialty $specialty;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->specialty = Specialty::create(['name' => 'Cardiologie', 'slug' => 'cardiologie', 'is_active' => true]);
    }

    private function fakePng(string $name = 'photo.png'): UploadedFile
    {
        return UploadedFile::fake()->createWithContent(
            $name,
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAusB9Wl2n1cAAAAASUVORK5CYII=')
        );
    }

    private function doctorPayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Dr Amine Berrada',
            'email' => 'amine.berrada@example.test',
            'phone' => '0611223344',
            'specialty_id' => $this->specialty->id,
            'clinic_address' => '45 avenue Mohammed V, Rabat',
            'consultation_fee' => 350,
            'experience_years' => 12,
            'bio' => 'Cardiologue spécialisé en échographie et suivi des maladies cardiovasculaires.',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'is_active' => '1',
        ], $overrides);
    }

    public function test_admin_can_create_a_doctor_with_photo_and_description(): void
    {
        $photo = $this->fakePng('docteur.png');

        $this->actingAs($this->admin)
            ->post(route('admin.doctors.store'), $this->doctorPayload(['photo' => $photo]))
            ->assertRedirect(route('admin.doctors.index'))
            ->assertSessionHas('status');

        $user = User::where('email', 'amine.berrada@example.test')->firstOrFail();
        $this->assertSame('doctor', $user->role);

        $doctor = Doctor::where('user_id', $user->id)->firstOrFail();
        $this->assertSame('Cardiologue spécialisé en échographie et suivi des maladies cardiovasculaires.', $doctor->bio);
        $this->assertNotNull($doctor->photo_path);
        $this->assertStringStartsWith('doctors/', $doctor->photo_path);
        Storage::disk('public')->assertExists($doctor->photo_path);
    }

    public function test_admin_can_replace_a_doctor_photo_and_description(): void
    {
        $doctor = Doctor::create([
            'user_id' => User::factory()->create(['role' => 'doctor'])->id,
            'specialty_id' => $this->specialty->id,
            'photo_path' => 'doctors/ancienne-photo.jpg',
            'clinic_address' => '10 rue de la Paix, Casablanca',
            'bio' => 'Ancienne description.',
            'consultation_fee' => 300,
            'experience_years' => 5,
            'is_active' => true,
        ]);
        Storage::disk('public')->put('doctors/ancienne-photo.jpg', 'ancienne');

        $newPhoto = $this->fakePng('nouvelle-photo.png');

        $this->actingAs($this->admin)
            ->patch(route('admin.doctors.update', $doctor), [
                'name' => $doctor->user->name,
                'email' => $doctor->user->email,
                'specialty_id' => $this->specialty->id,
                'clinic_address' => $doctor->clinic_address,
                'consultation_fee' => 300,
                'experience_years' => 5,
                'bio' => 'Nouvelle description mise à jour.',
                'is_active' => '1',
                'photo' => $newPhoto,
            ])
            ->assertRedirect(route('admin.doctors.index'))
            ->assertSessionHas('status');

        $doctor->refresh();
        $this->assertSame('Nouvelle description mise à jour.', $doctor->bio);
        $this->assertNotSame('doctors/ancienne-photo.jpg', $doctor->photo_path);
        Storage::disk('public')->assertExists($doctor->photo_path);
        Storage::disk('public')->assertMissing('doctors/ancienne-photo.jpg');
    }

    public function test_doctor_photo_must_be_a_valid_image(): void
    {
        $notAnImage = UploadedFile::fake()->create('document.pdf', 100, 'application/pdf');

        $this->actingAs($this->admin)
            ->from(route('admin.doctors.create'))
            ->post(route('admin.doctors.store'), $this->doctorPayload(['photo' => $notAnImage]))
            ->assertRedirect(route('admin.doctors.create'))
            ->assertSessionHasErrors('photo');

        $this->assertDatabaseMissing('users', ['email' => 'amine.berrada@example.test']);
    }

    public function test_only_admin_can_create_or_modify_doctors(): void
    {
        $patient = User::factory()->create(['role' => 'patient']);
        $doctorUser = User::factory()->create(['role' => 'doctor']);
        $doctor = Doctor::create([
            'user_id' => $doctorUser->id,
            'specialty_id' => $this->specialty->id,
            'clinic_address' => '10 rue de la Paix, Casablanca',
            'consultation_fee' => 300,
            'experience_years' => 5,
            'is_active' => true,
        ]);

        foreach ([$patient, $doctorUser] as $user) {
            $this->actingAs($user)->get(route('admin.doctors.create'))->assertForbidden();
            $this->actingAs($user)->post(route('admin.doctors.store'), $this->doctorPayload([
                'email' => 'intrus@example.test',
                'photo' => $this->fakePng('intrus.png'),
            ]))->assertForbidden();
            $this->actingAs($user)->patch(route('admin.doctors.update', $doctor), [
                'name' => 'Modifié par un intrus',
                'email' => $doctorUser->email,
                'specialty_id' => $this->specialty->id,
                'clinic_address' => $doctor->clinic_address,
                'consultation_fee' => 300,
                'experience_years' => 5,
                'bio' => 'Tentative non autorisée',
            ])->assertForbidden();
        }

        $this->assertDatabaseMissing('users', ['email' => 'intrus@example.test']);
        $this->assertSame('10 rue de la Paix, Casablanca', $doctor->fresh()->clinic_address);
        $this->assertNull($doctor->fresh()->bio);
    }
}
