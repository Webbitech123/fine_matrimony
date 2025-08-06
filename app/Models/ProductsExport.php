<?php

namespace App\Models;

use App\Models\Member;
use App\Models\Education;
use App\Models\Career;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ProductsExport implements FromCollection, WithMapping, WithHeadings
{
     
    private $fromDate;
    private $toDate;

    public function __construct($fromDate, $toDate)
    {
        $this->fromDate = $fromDate;
        $this->toDate = $toDate;
    }
    
    public function collection()
    {
        try
        {
            return User::leftJoin('members', 'users.id', '=', 'members.user_id')
            ->leftJoin('packages', 'members.current_package_id', '=', 'packages.id')
            ->leftJoin('addresses', 'users.id', '=', 'addresses.user_id')

            
            ->leftJoin('countries as present_countries', function($join) {
            $join->on('addresses.country_id', '=', 'present_countries.id')
                 ->where('addresses.type', '=', 'present');
            })
            ->leftJoin('states as present_states', function($join) {
                $join->on('addresses.state_id', '=', 'present_states.id')
                     ->where('addresses.type', '=', 'present');
            })
            ->leftJoin('cities as present_cities', function($join) {
                $join->on('addresses.city_id', '=', 'present_cities.id')
                     ->where('addresses.type', '=', 'present');
            })
            ->leftJoin('countries as permanent_countries', function($join) {
                $join->on('addresses.country_id', '=', 'permanent_countries.id')
                     ->where('addresses.type', '=', 'permanent');
            })
            ->leftJoin('states as permanent_states', function($join) {
                $join->on('addresses.state_id', '=', 'permanent_states.id')
                     ->where('addresses.type', '=', 'permanent');
            })
            ->leftJoin('cities as permanent_cities', function($join) {
                $join->on('addresses.city_id', '=', 'permanent_cities.id')
                     ->where('addresses.type', '=', 'permanent');
            })
    
    
        ->leftJoin('spiritual_backgrounds', 'users.id', '=', 'spiritual_backgrounds.user_id')
        ->leftJoin('religions', 'spiritual_backgrounds.religion_id', '=', 'religions.id')
        ->leftJoin('castes', 'spiritual_backgrounds.caste_id', '=', 'castes.id')
        ->leftJoin('sub_castes', 'spiritual_backgrounds.sub_caste_id', '=', 'sub_castes.id')
        ->leftJoin('education', 'users.id', '=', 'education.user_id')
        ->leftJoin('careers', 'users.id', '=', 'careers.user_id')
        ->leftJoin('physical_attributes', 'users.id', '=', 'physical_attributes.user_id')
        ->leftJoin('lifestyles', 'users.id', '=', 'lifestyles.user_id')
        ->leftJoin('families', 'users.id', '=', 'families.user_id')
        ->leftJoin('astrologies', 'users.id', '=', 'astrologies.user_id')
        ->leftJoin('family_values', 'users.id', '=', 'family_values.id')
        ->leftJoin('raasis', 'astrologies.sun_sign', '=', 'raasis.raasi_id')
        ->leftJoin('star', 'astrologies.moon_sign', '=', 'star.star_id')
        ->leftJoin('marital_statuses', 'members.marital_status_id', '=', 'marital_statuses.id')
        ->leftJoin('family_statuses', 'family_statuses.id', '=', 'families.family_status')
             ->select('users.*', 'members.*', 'education.*','physical_attributes.*','careers.*','addresses.*',
                'present_countries.name as present_countries_name',
                'present_states.name as present_states_name',
                'present_cities.name as present_cities_name',
                'permanent_countries.name as permanent_countries_name',
                'permanent_states.name as permanent_states_name',
                'permanent_cities.name as permanent_cities_name',
                'users.id as member_user_id','family_values.name as family_values_name',
                'religions.name as religions_name','castes.name as castes_name','sub_castes.name as sub_castes_name','spiritual_backgrounds.*','lifestyles.*','astrologies.*','families.*',
                'packages.name as package_name', 'packages.price as package_price',
                'raasis.raasi as sun_sign','star.star as moon_sign','marital_statuses.name as marital_status_id','family_statuses.name as family_status_name')
            ->whereDate('users.created_at', '>=', $this->fromDate)
            ->whereDate('users.created_at', '<=', $this->toDate)
             ->where('users.membership', 1)
             ->where('users.id', '!=', 1)
             ->where('users.user_type', '=', 'user')
             ->get();
    }
             catch (\Illuminate\Database\QueryException $e) {
    $errorMessage = $e->getMessage();
    $errorCode = $e->getCode();
    // Handle or log the exception
}

    }

    public function headings(): array
    {
        return [
            'Id',
            'Date Of Registration',
            'Member Code',
            'Name',
            'Gender',
            'Phone',
            'Age',
            'Date Of Birth',
            'Height',
            'Religion',
            'Caste',
            'Sub caste',
            'Marital Status',
            'Work countries',
            'Work states',
            'Work cities',
            'Degree',
            'Institution',
            'Occupation',
            'Company',
            'Salary',
            'Weight',
            'Physically Challenged',
            'Type Of Disability',
            'Sun sign',
            'moon sign',
            'Time of birth',
            'City of birth',
            'Family countries',
            'Family states',
            'Family cities',
            'Family Status',
            'Current Package (Name)',
            'Current Package (Price)',
            'Plan Expired Date',
        ];
    }

    /**
    * @var Member $Member
    */
    public function map($Member): array
    {
        
        // $educations = Education::where('user_id', $Member->member_user_id)->get();
        // $institutions = $educations->pluck('institution')->toArray();
        // $formattedInstitutions = implode(', ', $institutions);
    
    
        // return [
        //     $Member->member_user_id, 
        //     $Member->first_name . ' ' . $Member->last_name, 
        //     ($Member->gender == 1) ? 'Male' : 'Female', 
        //     $Member->email, 
        //     $Member->phone, 
        //     $Member->countries_name, 
        //     $Member->states_name, 
        //     $Member->cities_name, 
        //     $Member->postal_code, 
        //     $formattedInstitutions,
        //     ($Member->marital_status_id == 1) ? 'Single' : 'Divorced',
        //     $Member->children, 
        //     $Member->on_behalves_name, 
        //     ($Member->membership == 1) ? 'Free Member' : 'Premium Member', 
        //     $Member->package_name, 
        //     $Member->package_price, 
        // ];
        
     $users = User::where('id', $Member->member_user_id)->get();
        $code = "";
        if ($users->count() > 0) {
            $code = $users->first()->user_unique_id;
           
        }   
        
        $educations = Education::where('user_id', $Member->member_user_id)->get();
        $degrees = $educations->pluck('degree')->toArray();
        $formattedDegree = [];
        
        foreach ($degrees as $degree_id) {
            // Retrieve the degree_name for each degree_id
            $degree = Degree::where('degree_id', $degree_id)->first();
            
            // Check if the degree exists
            if ($degree) {
                $degree_name = $degree->degree_name;
                $formattedDegree[] = $degree_name;
            }
        }
        $formattedDegree = implode(', ', $formattedDegree);
    
        $careers = Career::where('user_id', $Member->member_user_id)->get();
        $Getcareers = $careers->pluck('designation')->toArray();
        $formattedCareers =[];
        
        foreach($Getcareers as $career_id){
             // Retrieve the occupation for each degree_id
            $occupation = Occupation::where('occupation_id', $career_id)->first();
              if ($occupation) {
            $occupation_name = $occupation->occupation;
            $formattedCareers[]=$occupation_name;
              }
            
        }
        $formattedCareers = implode(', ', $formattedCareers);
    

    // Check if the member_user_id already exists in the results array
    $existingRow = $this->findExistingRow($Member->member_user_id);
    if ($existingRow !== null) {
        // Merge the formattedInstitutions value with the existing row
        $existingRow[9] .= ', ' . $formattedDegree;
        $existingRow[9] .= ', ' . $formattedCareers;
        return [];
    }

    $birthday = new \DateTime($Member->birthday);
        $currentDate = new \DateTime();
        $age = $currentDate->diff($birthday)->y;
        
        $row = [
            $Member->member_user_id, 
            $Member->date_of_registration, 
            $code, 
            $Member->name, 
            ($Member->gender == 1) ? 'Male' : 'Female', 
            $Member->phone, 
            $age, 
            $birthday->format('Y-m-d'), 
            $Member->height, 
            $Member->religions_name, 
            $Member->castes_name, 
            $Member->sub_castes_name, 
            $Member->marital_status_id, 
            $Member->present_countries_name,
            $Member->present_states_name,
            $Member->present_cities_name, 
            $formattedDegree,
            $Member->institution,
            $formattedCareers,
            $Member->company,
            $Member->income_amount,
            $Member->weight,
            ($Member->physical_status !== null && $Member->physical_status !== '') ? (($Member->physical_status == 2) ? 'Normal' : 'Physically Challenged') : '', 
            $Member->type_of_disability, 
            $Member->sun_sign, 
            $Member->moon_sign, 
            $Member->time_of_birth, 
            $Member->city_of_birth,
            $Member->permanent_countries_name,
            $Member->permanent_states_name,
            $Member->permanent_cities_name,
            $Member->family_status_name,
            $Member->package_name, 
            $Member->package_price,
            $Member->package_validity,
        ];

    // Add the row to the results array
    $this->results[] = $row;

    return $row;
}

private function findExistingRow($memberUserId)
{
    foreach ($this->results() as &$result) {
        if ($result[0] == $memberUserId) {
            return $result;
        }
    }

    return null;
}

private function results()
{
    if (!isset($this->results)) {
        $this->results = [];
    }

    return $this->results;

    }
}
