<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\{Doctor, DoctorAvailability, Specialty, Appointment, Review};
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $specialties = collect(['Cardiologie','Dermatologie','Pédiatrie','Dentisterie','Ophtalmologie','Médecine générale','Gynécologie'])->mapWithKeys(fn($name)=>[$name=>Specialty::firstOrCreate(['slug'=>\Illuminate\Support\Str::slug($name)],['name'=>$name])]);
        User::firstOrCreate(['email'=>'admin@medirdv.test'],['name'=>'Administrateur','password'=>'Password123!','role'=>'admin']);
        $patients=[];
        foreach(range(1,5) as $i) $patients[] = User::firstOrCreate(['email'=>"patient$i@medirdv.test"],['name'=>"Patient Démo $i",'password'=>'Password123!','role'=>'patient','phone'=>"060000000$i"]);
        foreach(range(1,7) as $i) {
            $user=User::firstOrCreate(['email'=>"medecin$i@medirdv.test"],['name'=>"Dr Démo $i",'password'=>'Password123!','role'=>'doctor','phone'=>"061000000$i"]);
            $doctor=Doctor::firstOrCreate(['user_id'=>$user->id],['specialty_id'=>$specialties->values()[($i-1)%$specialties->count()]->id,'photo_path'=>"doctors/doctor-$i.jpg",'clinic_address'=>'Centre médical, Casablanca','bio'=>'Médecin à votre écoute, consultations sur rendez-vous.','consultation_fee'=>250,'experience_years'=>5+$i]);
            foreach([1,2,3,4,5] as $weekday) DoctorAvailability::firstOrCreate(['doctor_id'=>$doctor->id,'day_of_week'=>$weekday,'available_on'=>null],['start_time'=>'09:00','end_time'=>'17:00','slot_duration'=>30,'is_available'=>true]);
        }
        if(Appointment::count()===0) {
            $doctor=Doctor::first();
            foreach($patients as $i=>$patient) Appointment::create(['doctor_id'=>$doctor->id,'patient_id'=>$patient->id,'starts_at'=>now()->addDays($i+2)->setTime(10+$i,0),'ends_at'=>now()->addDays($i+2)->setTime(10+$i,30),'reason'=>'Consultation de démonstration','status'=>$i%2?'confirmed':'pending']);
        }
        if(Review::count()===0) {
            $comments=[
                5=>['Très bon accueil, le docteur prend vraiment le temps d’expliquer.','Consultation claire et rassurante, je recommande vivement.','Praticien à l’écoute, rendez-vous à l’heure et suivi sérieux.'],
                4=>['Bonne consultation, explications simples et précises.','Cabinet propre et équipe sympathique, je reviendrai si besoin.','Rendez-vous respecté, diagnostic clair et conseils utiles.'],
            ];
            foreach(Doctor::orderBy('id')->get() as $dIndex=>$doctor) {
                // Dr Démo 1 : on laisse Patient Démo 2 sans avis pour la démonstration.
                $reviewerIndexes = $dIndex===0 ? [0,2,3] : [$dIndex%5,($dIndex+1)%5,($dIndex+3)%5];
                $ratings = $dIndex%2===0 ? [5,4,5] : [4,5,4];
                foreach($reviewerIndexes as $j=>$patientIndex) {
                    $rating=$ratings[$j];
                    Review::firstOrCreate(
                        ['doctor_id'=>$doctor->id,'patient_id'=>$patients[$patientIndex]->id],
                        ['rating'=>$rating,'comment'=>$comments[$rating][$j%count($comments[$rating])]]
                    );
                }
            }
        }
    }
}
