<?php

namespace App\Http\Controllers\Mobile;

use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\PatientDetail;
use App\Models\PatientAppointment;
use App\Models\Prescription;
use App\Models\Invoice;
use App\Models\PatientTreatmentPlan;
use App\Models\ExamInvestigation;
use App\Models\DoctorDetail;
use App\Models\AppointmentStatus;
use App\Models\User;
use App\Models\Setting;
use App\Models\UserLogs;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Exception;
use Illuminate\Validation\ValidationException;
use NumberFormatter;

class MobileController extends Controller
{

    public function patientDetails()
    {
        $patientDetail = PatientDetail::all();
        return response()->json([
            'status' => 'success',
            'data' => $patientDetail
        ]);
    }
    //  authentication
    private function Authentication(Request $request)
    {
        $token = $request->bearerToken();
        if (!$token) {
            $token = $request->input('access_token');  // Try from body or query string
        }
        if (!$token) {
            return response()->json([
                'status' => 'error',
                'message' => 'UnAutherized User'
            ]);
        }

        $user = User::where('access_token', $token)->first();

        if (!$user || $user->access_expire < Now()) {
            return response()->json([
                'status' => 'error',
                'message' => 'invalid unauthorized user or expire token '
            ]);
        }
        return $user;
    }
    //patient
    public function patientDashboard($patientId, Request $request)
    {
        try {

            $AuthenticUser = $this->Authentication($request);
            if ($AuthenticUser instanceof \Illuminate\Http\JsonResponse) {
                return $AuthenticUser;
            }
            $appointments = PatientAppointment::where('user_id', '=', $patientId)->get()->count();
            $prescriptions = Prescription::where('user_id', $patientId)->get()->count();
            $invoice = Invoice::where('user_id', $patientId)->get()->count();
            $treatmentPlan = PatientTreatmentPlan::where('patient_id', $patientId)->get()->count();
            $examInvestigation = ExamInvestigation::where('patient_id', $patientId)->get()->count();
            $stats = [
                'Appointments' => $appointments,
                'Prescription' => $prescriptions,
                'Invoice' => $invoice,
                'TreatmentPlan' => $treatmentPlan,
                'ExamInvestigation' => $examInvestigation,

            ];
            $data = [
                'stats' => $stats
            ];

            return response()->json(['status' => 'true', 'data' => $data]);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    public function viewAppointments($patientId, $appointmentId, Request $request)
    {
        try {

            $AuthenticUser = $this->Authentication($request);
            if ($AuthenticUser instanceof \Illuminate\Http\JsonResponse) {
                return $AuthenticUser;
            }
            $appointments = PatientAppointment::where('user_id', '=', $patientId,)
                ->where('id', '=', $appointmentId)
                ->get();
            $data = [
                'appointment' => $appointments
            ];
            return response()->json(['status' => 'true',  'data' => $data]);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'error' => $e->getMessage()
            ], 404);
        }
    }
    //Doctors
    public function doctorList(Request $request)
    {
        try {

            // $AuthenticUser = $this->Authentication($request);
            // if ($AuthenticUser instanceof \Illuminate\Http\JsonResponse) {
            //     return $AuthenticUser;
            // }
            $doctors = DoctorDetail::with('user:id,name,email')->wherehas('user')
                ->select('user_id', 'specialist', 'designation', 'fee', 'experience', 'day_from', 'day_to', 'timing', 'availability', 'address')->get()->makehidden('user_id');
            $doctorData = [];
            foreach ($doctors as $doctor) {
                $doctorData[] = [
                    'doctor_id' => $doctor->user->id,
                    'name' => $doctor->user->name,
                    'email' => $doctor->user->email,
                    'specialist' => $doctor->specialist,
                    'designation' => $doctor->designation,
                    'fee' => $doctor->fee,
                    'experience' => $doctor->experience,
                    'working_days' => $doctor->day_to
                        ? $doctor->day_from . ' to ' . $doctor->day_to
                        : $doctor->day_from,
                    'timing' => $doctor->timing,
                    'availability' => $doctor->availability,
                    'address' => $doctor->address,
                ];
            }
            $data = [
                'doctors' => $doctorData
            ];
            return response()->json(['status' => true,  'data' => $data]);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'error' => $e->getMessage()
            ], 404);
        }
    }
    public function doctorView($id, Request $request)
    {
        try {

            // $AuthenticUser = $this->Authentication($request);
            // if ($AuthenticUser instanceof \Illuminate\Http\JsonResponse) {
            //     return $AuthenticUser;
            // }
            $doctorView = DoctorDetail::with('user:id,name,email')->where('user_id', '=', $id)->wherehas('user')
                ->select('user_id', 'specialist', 'designation', 'fee', 'experience', 'day_from', 'day_to', 'timing', 'availability', 'address')->first()->makehidden(['user_id']);
            if (!$doctorView) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Doctor Details'

                ]);
            }
            $doctor = [
                'id' => $doctorView->user->id,
                'name' => $doctorView->user->name,
                'email' => $doctorView->user->email,
                'specialist' => $doctorView->specialist,
                'designation' => $doctorView->designation,
                'fee' => $doctorView->fee,
                'experience' => $doctorView->experience,
                'working_days' => $doctorView->day_to
                    ? $doctorView->day_from . ' to ' . $doctorView->day_to
                    : $doctorView->day_from,
                'timing' => $doctorView->timing,
                'availability' => $doctorView->availability,
                'address' => $doctorView->address,

            ];
            $data = [
                'doctor' => $doctor
            ];
            return response()->json(['status' => 'success', 'message' => 'Doctor Details',  'data' => $data]);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'error' => $e->getMessage()
            ], 404);
        }
    }
    //  one doctor  all appointments
    public function doctorAppointments($id, Request $request)
    {
        try {

            $AuthenticUser = $this->Authentication($request);
            if ($AuthenticUser instanceof \Illuminate\Http\JsonResponse) {
                return $AuthenticUser;
            }
            $appointments = PatientAppointment::with('user:id,name', 'doctor:id,name')->where('doctor_id', '=', $id)->wherehas('doctor') // doctor_id, not user_id
                ->select('id', 'user_id', 'doctor_id', 'appointment_number', 'start_time', 'end_time', 'appointment_date', 'problem')
                ->get();
            $_appointments = [];
            foreach ($appointments as $appointment) {
                $_appointments[] = [
                    'patient_name' => $appointment->user->name,
                    'doctor_name' => $appointment->doctor->name,
                    'appointment_id' => $appointment->id,
                    'appointment_number' => $appointment->appointment_number,
                    'start_time' => $appointment->start_time,
                    'end_time' => $appointment->end_time,
                    'appointment_date' => $appointment->appointment_date,
                    'problem' => $appointment->problem,
                ];
            }
            $data = [
                'appointments' => $_appointments
            ];
            return response()->json([
                'status' => true,
                'data' => $data
            ]);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'error' => $e->getMessage()
            ], 404);
        }
    }
    // Book appointment
    public function BookAppointment(Request $request,)
    {
        try {

            // $AuthenticUser = $this->Authentication($request);
            // if ($AuthenticUser instanceof \Illuminate\Http\JsonResponse) {
            //     return $AuthenticUser;
            // }
            $request->validate([
                'user_id' => 'required|exists:users,id',
                'doctor_id' => 'required|exists:users,id',
                'appointment_date' => 'required|date|after_or_equal:today',
                'start_time' => 'required|date_format:H:i',
                'problem' => 'nullable|min:5'

            ]);
            $doctorDetails = DoctorDetail::where('user_id',  $request->doctor_id)->first();
            $dayfrom = $doctorDetails->day_from;
            $dayto = $doctorDetails->day_to;
            $appointmentDay = Carbon::parse($request->appointment_date)->format('l');
            $weekDays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
            $allowAppointment = false;
            if ($dayto == null) {
                if ($appointmentDay == $dayfrom) {
                    // appointment allowed
                    $allowAppointment = true;
                }
            } else {
                $fromIndex = array_search($dayfrom, $weekDays);
                $toIndex = array_search($dayto, $weekDays);
                $appointmentIndex = array_search($appointmentDay, $weekDays);
                if ($appointmentIndex >= $fromIndex && $appointmentIndex <= $toIndex) {
                    // appointment allowed
                    $allowAppointment = true;
                }
            }
            if (!$allowAppointment) {
                return response()->json([
                    'status' => 'error',
                    'Message' => "Doctor is not availabale to day "
                ]);
            }
            $patientAppointment = new PatientAppointment();
            $start_time = Carbon::createFromFormat('H:i', $request->start_time);
            $end_time = $start_time->copy()->addMinutes(15)->toTimeString();
            $existingappointment = PatientAppointment::where('doctor_id', $request->doctor_id)->where('appointment_date', $request->appointment_date)
                ->where(function ($query) use ($request, $end_time) {
                    $query->whereBetween('start_time', [$request->start_time, $request->end_time])->orwhereBetween('end_time', [$request->start_time, $request->end_time])
                        ->orwhere(function ($q) use ($request, $end_time) {
                            $q->where('start_time', '<=', $request->start_time)
                                ->where('end_time', '>=', $end_time);
                        });
                })->first();
            if ($existingappointment) {
                return response()->json(
                    [
                        'status' => 'error',
                        'message' => 'Time slot already booked'
                    ]
                );
            }

            $patientAppointment->fill($request->all());
            $patientAppointment->created_by = $request->user_id;
            $patientAppointment->end_time = $end_time;
            $patientAppointment->save();
            $start_time = Carbon::createFromFormat('H:i', $patientAppointment->start_time);
            $patientAppointment->end_time = $start_time->copy()->addMinutes(15)->toTimeString();
            $appointmentNumber = getDocNumber($patientAppointment->id, 'APT');
            $patientAppointment->appointment_number = $appointmentNumber;
            $patientAppointment->save();
            $data = [
                'appointment' => $patientAppointment->makeHidden(['created_at', 'updated_at', 'id'])
            ];
            return response()->json(['status' => 'success',  'data' => $data]);
        } catch (ValidationException $e) {
            return response()->json([
                'status' => 'error',
                'errors' => $e->errors() // this will show field-specific validation errors
            ], 422);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'error' => $e->getMessage()
            ], 404);
        }
    }
    //invoices view patient
    public function InvoiceView($id, Request $request)
    {
        try {

            $AuthenticUser = $this->Authentication($request);
            if ($AuthenticUser instanceof \Illuminate\Http\JsonResponse) {
                return $AuthenticUser;
            }
            $invoices = Invoice::with('user:id', 'users:id,name')->where('user_id', '=', $id)->wherehas('user')->select()->get()->makeHidden('user_id')
                ->map(function ($doctors) {
                    $appointment = patientAppointment::where('user_id', $doctors->user_id)
                        ->where('doctor_id', $doctors->doctor_id)
                        ->whereDate('appointment_date', $doctors->invoice_date)
                        ->first();
                    return [
                        'id' => $doctors->id,
                        'company' => $doctors->company_id,
                        'date' => $doctors->invoice_date,
                        'total' => $doctors->total,
                        'vat-percentage' => $doctors->vat_percentage,
                        'total-vat' => $doctors->total_vat,
                        'discount-percentage' => $doctors->discount_percentage,
                        'total-discount' => $doctors->total_discount,
                        'grand-total' => $doctors->grand_total,
                        'paid' => $doctors->paid,
                        'due' => $doctors->due,
                        'doctor-Id' => $doctors->doctor_id,
                        'name' => $doctors->users->name,
                        'commission-percentage' => $doctors->commission_percentage,
                        'total-commission' => $doctors->total_commission,
                    ];
                });
            return response()->json(['status' => true,  'invoices' => $invoices]);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'error' => $e->getMessage()
            ], 404);
        }
    }
    //login and logout
    public function Login(Request $request)
    {
        try {
            // Step 1: Find patient detail by MRN
            var_dump($request->mrn_number);
            $patient = PatientDetail::where('mrn_number', $request->mrn_number)->first();
            if (!$patient) {
                return response()->json(['status' => 'error', 'error' => 'MRN not found in patient details'], 404);
            }
            // Step 2: Get user using patient.user_id
            $user = User::find($patient->user_id);
            if (!$user) {
                return response()->json(['status' => 'error', 'error' => 'User not found for this MRN'], 404);
            }

            // Step 3: Generate and save tokens
            $accessToken = $this->generateAccessToken(16);
            $refreshToken = $this->generateRefreshToken(16);

            $user->access_token = $accessToken;
            $user->refresh_token = $refreshToken;
            $user->access_expire = Carbon::now()->addMinutes(60);
            $user->save();
            // Step 4: Response
            $data = [
                'user_id' => $user->id,
                'name' => $user->name,
                'gender' => $user->gender,
                'mrn' => $patient->mrn,
                'access_token' => $accessToken,
                'refresh_token' => $refreshToken,
                'expires_in' => \Carbon\Carbon::now()->addMinutes(60)->toDateTimeString()
            ];

            return response()->json([
                'status' => 'success',
                'login' => 'successfully logged in',
                'data' => $data
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    public function Logout(Request $request)
    {
        $token = $token = $request->bearerToken();
        if (!$token) {
            $token = $request->input('access_token');  // Try from body or query string
        }
        if (!$token) {
            return response()->json([
                'status' => 'error',
                'message' => 'please login '
            ]);
        }
        $user = User::where('access_token', '=', $token)->first();
        if (!$token) {
            return response()->json([
                'status' => 'error',
                'message' => 'Please login'
            ]);
        }
        $user->access_token = null;
        $user->refresh_token = null;
        $user->access_expire = null;
        $user->save();
        return response()->json([
            'status' => 'success',
            'message' => 'Logout Successfully'
        ]);
    }
    //doctor view his patinet
    public function doctorPatients($id)
    {
        try {
            // 1. DoctorDetail ke through doctor ka user nikalo
            $doctorDetail = DoctorDetail::with('user.doctorAppointments.patient.patientDetails')->where('user_id', $id)->first();
            if (!$doctorDetail) {
                return response()->json(['message' => 'Doctor not found'], 404);
            }
            // 2. Doctor user
            $doctor = $doctorDetail->user;
            // 3. Appointments se patients nikalo
            $patients = $doctor->doctorAppointments->map(function ($appointment) {
                $patientUser = $appointment->patient;
                return [
                    'id' => $patientUser->id,
                    'name' => $patientUser->name,
                    'email' => $patientUser->email,
                    'cnic' => optional($patientUser->patientDetails)->cnic,
                    'mrn_number' => optional($patientUser->patientDetails)->mrn_number,
                    'martial status' => optional($patientUser->patientDetails)->marital_status,

                ];
            });

            return response()->json([
                'status' => 'success',
                'doctor' => $doctor->name,
                'patients' => $patients
            ]);
        } catch (Exception $e) {
            return response()->json(['status' => 'error', $e->getMessage()], 404);
        }
    }
    //invoice view
    public function invoiceDetail($id)
    {
        try {
            $invoice = Invoice::with(['user.patientDetails', 'users', 'invoiceItems'])->where('id', $id)->first();
            // $setting = DB::Table('settings');
            $setting = Setting::pluck('value', 'key')->toArray();
            if (!$invoice) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'no invoice'
                ]);
            }

            $patient = $invoice->user;
            $patientDetail = $patient->patientDetails;
            $doctor = $invoice->users;
            $items = $invoice->invoiceItems;


            return view('invoiceView.invoiceView', ['patient' => $patient, 'patientDetail' => $patientDetail, 'doctor' => $doctor, 'items' => $items, 'invoice' => $invoice, 'setting' => $setting]);
        } catch (Exception $e) {
            return response()->json(['status' => 'error', $e->getMessage()], 404);
        }
    }
    public function show(PatientAppointment $patientAppointment, $id)
    {
        $statuses = AppointmentStatus::get();

        $patientAppointment = PatientAppointment::with(['patient.patientDetails', 'doctor'])
            ->find($id);

        if (!$patientAppointment) {
            return response()->json(['error' => 'Appointment not found'], 404);
        }




        // exit;
        // if (
        //     (auth()->user()->hasRole('Patient') && auth()->id() != $patientAppointment->user_id) ||
        //     (auth()->user()->hasRole('Doctor') && auth()->id() != $patientAppointment->doctor_id)
        // ) {
        //     return redirect()->route('dashboard');
        // }
        $doctorDetail = DoctorDetail::all();
        $setting = Setting::pluck('value', 'key')->toArray();
        // dd($setting);
        // exit;
        // Fix: Use 'patient' instead of 'user'
        $profilePicture = null;
        if ($patientAppointment->patient && $patientAppointment->patient->id) {
            $profile = Storage::files("uploads/patient/{$patientAppointment->patient->id}/profile_picture");
            $profilePicture = count($profile) > 0 ? $profile[0] : null;
        }

        $logs = UserLogs::where('table_name', 'patient_appointments')
            ->orderBy('id', 'desc')
            ->with('user')
            ->paginate(10);

        return view('patient-appointment.appointmentShow', compact(
            'patientAppointment',
            'statuses',
            'profilePicture',
            'doctorDetail',
            'logs',
            'setting'

        ));
    }
    public function patientAllAppointments($patientId, Request $request)
    {
        try {

            // $AuthenticUser = $this->Authentication($request);
            // if ($AuthenticUser instanceof \Illuminate\Http\JsonResponse) {
            //     return $AuthenticUser;
            // }

            dd("hello world");
            // $appointments = PatientAppointment::with('doctor:id,name')->where('user_id', '=', $patientId)->get();
            // $data = [
            //     'appointments' => $appointments,
            // ];

            // return response()->json(['status' => 'true',  'data' => $data]);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'error' => $e->getMessage()
            ], 404);
        }
    }
    public function hello($patientId)
    {
        return "hello Aqeel ";
    }
}
