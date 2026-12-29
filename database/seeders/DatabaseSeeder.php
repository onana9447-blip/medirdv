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

        $patientNames = ['Yasmine El Amrani','Mohamed Ouali','Sanae Bennani','Hicham Lahlou','Kenza Berrada'];
        $patients=[];
        foreach($patientNames as $i=>$name) $patients[] = User::firstOrCreate(['email'=>'patient'.($i+1).'@medirdv.test'],['name'=>$name,'password'=>'Password123!','role'=>'patient','phone'=>'060000000'.($i+1)]);

        $doctorProfiles = [
            1 => ['name'=>'Dr Amine Benjelloun','specialty'=>'Cardiologie','address'=>'Résidence Al Manar, 45 bd Zerktouni, Casablanca','experience'=>12,'bio'=>'Cardiologue, ancien interne des hôpitaux de Casablanca. Suivi de l’hypertension artérielle et des maladies cardiovasculaires, réalisation d’électrocardiogrammes. Consultations sur rendez-vous.'],
            2 => ['name'=>'Dr Salma El Idrissi','specialty'=>'Dermatologie','address'=>'Cabinet Atlas, 12 rue Ibnou Mounir, Casablanca','experience'=>9,'bio'=>'Dermatologue et vénérologue. Prise en charge de l’acné, de l’eczéma, des allergies cutanées et du dépistage des lésions pigmentées. Consultations adultes et enfants.'],
            3 => ['name'=>'Dr Youssef Berrada','specialty'=>'Pédiatrie','address'=>'Clinique Al Amal, 210 bd Mohammed V, Casablanca','experience'=>11,'bio'=>'Pédiatre. Suivi de croissance, vaccinations et pathologies courantes du nourrisson et de l’enfant. Consultations programmées sur rendez-vous.'],
            4 => ['name'=>'Dr Imane Tazi','specialty'=>'Dentisterie','address'=>'Cabinet Dentaire Anfa, 8 rue du Parc, Casablanca','experience'=>8,'bio'=>'Chirurgien-dentiste. Soins conservateurs, détartrage, traitement des caries et bilans bucco-dentaires pour adultes et enfants.'],
            5 => ['name'=>'Dr Karim Alaoui','specialty'=>'Ophtalmologie','address'=>'Centre Ophtalmologique Maarif, 77 bd Bir Anzarane, Casablanca','experience'=>14,'bio'=>'Ophtalmologue. Contrôle de la vue, dépistage du glaucome et de la cataracte, suivi des troubles visuels et prescription de corrections adaptées.'],
            6 => ['name'=>'Dr Nadia Chraibi','specialty'=>'Médecine générale','address'=>'Cabinet El Firdaous, 3 rue Taha Hussein, Casablanca','experience'=>10,'bio'=>'Médecin généraliste. Consultations de médecine générale, suivi des maladies chroniques, bilans de santé et orientation vers les spécialistes si nécessaire.'],
            7 => ['name'=>'Dr Mehdi Bencheikh','specialty'=>'Gynécologie','address'=>'Polyclinique Al Madina, 5 bd Yacoub El Mansour, Casablanca','experience'=>13,'bio'=>'Gynécologue-obstétricien. Suivi gynécologique, contraception, dépistage et accompagnement de la grossesse.'],
        ];
        foreach($doctorProfiles as $i=>$profile) {
            $user=User::firstOrCreate(['email'=>"medecin$i@medirdv.test"],['name'=>$profile['name'],'password'=>'Password123!','role'=>'doctor','phone'=>"061000000$i"]);
            $doctor=Doctor::firstOrCreate(['user_id'=>$user->id],['specialty_id'=>$specialties[$profile['specialty']]->id,'photo_path'=>"doctors/doctor-$i.jpg",'clinic_address'=>$profile['address'],'bio'=>$profile['bio'],'consultation_fee'=>250,'experience_years'=>$profile['experience']]);
            foreach([1,2,3,4,5] as $weekday) DoctorAvailability::firstOrCreate(['doctor_id'=>$doctor->id,'day_of_week'=>$weekday,'available_on'=>null],['start_time'=>'09:00','end_time'=>'17:00','slot_duration'=>30,'is_available'=>true]);
        }
        if(Appointment::count()===0) {
            $doctor=Doctor::first();
            $reasons=['Bilan cardiologique','Suivi tension artérielle','Palpitations à explorer','Contrôle annuel','Consultation de suivi'];
            foreach($patients as $i=>$patient) Appointment::create(['doctor_id'=>$doctor->id,'patient_id'=>$patient->id,'starts_at'=>now()->addDays($i+2)->setTime(10+$i,0),'ends_at'=>now()->addDays($i+2)->setTime(10+$i,30),'reason'=>$reasons[$i] ?? 'Consultation de suivi','status'=>$i%2?'confirmed':'pending']);
        }
        if(Review::count()===0) {
            $comments=[
                5=>['Très bon accueil, le docteur prend vraiment le temps d’expliquer.','Consultation claire et rassurante, je recommande vivement.','Praticien à l’écoute, rendez-vous à l’heure et suivi sérieux.'],
                4=>['Bonne consultation, explications simples et précises.','Cabinet propre et équipe sympathique, je reviendrai si besoin.','Rendez-vous respecté, diagnostic clair et conseils utiles.'],
            ];
            foreach(Doctor::orderBy('id')->get() as $dIndex=>$doctor) {
                // Dr Amine Benjelloun : Mohamed Ouali reste sans avis pour pouvoir tester le dépôt d’un avis.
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
