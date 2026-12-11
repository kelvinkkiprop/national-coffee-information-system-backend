<?php

namespace App\Http\Controllers\Main;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// Add
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use PDF;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Main\MovementPermit;
use App\Models\Main\Payment;
use App\Models\Settings\IssuingBody;
use App\Models\Settings\CoffeeSpecies;
use App\Models\Settings\CoffeeForm;
use App\Models\Settings\Tariff;
use App\Models\Settings\MovementPermitType;
use App\Models\Others\MovementPermitStatus;
use App\Models\Others\County;
// Notifications
use Illuminate\Support\Facades\Mail;
use App\Mail\AlertMail;

class MovementPermitController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $mCurrentUser= auth()->user();
        $mCurrentUser?->load('role');
        // return $mCurrentUser->role?->type_id;
        if($mCurrentUser->role?->type_id==2){
            return MovementPermit::with(['user','issuingBody','type','county','coffeeSpecies','coffeeForm','status','payment.status'])->where('user_id', $mCurrentUser->id)->orderBy('created_at', 'desc')->paginate(10);
        }else{
            return MovementPermit::with(['user','issuingBody','type','county','coffeeSpecies','coffeeForm','status','payment.status'])->orderBy('created_at', 'desc')->paginate(10);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $fields = $request->validate([
            'issuing_body_id' => 'required|integer',
            'type_id' => 'required|integer',
            'county_id' => 'nullable|required_if:issuing_body_id,2|integer',
            'mark' => 'nullable|string',
            'coffee_species_id' => 'required|integer',
            'coffee_form_id' => 'required|integer',
            'number_of_bags' => 'required|integer',
            'origin' => 'required|string',
            'destination' => 'required|string',
            'distance' => 'required|integer',
            'vehicle_registration_number' => 'required|string',
            'driver_name' => 'required|string',
            'driver_id_number' => 'required|string',
            'booking_slip' => 'nullable|required_if:issuing_body_id,2|file|mimes:pdf|max:40960',
            'booking_slip_number' => 'nullable|required_if:issuing_body_id,2|string',
        ]);

        $path_uploads = config('app.paths.file_upload');
        // Common
        $mBookingSlip=null;
        if ($request->hasFile('booking_slip')){
            $mBookingSlip = time().uniqid().'.'.$request->booking_slip->extension();
            $request->booking_slip->storeAs($path_uploads, $mBookingSlip, 'public');
        }

        $mIssuingBody = IssuingBody::find($fields['issuing_body_id']);
        // if($mIssuingBody->id !=1 ){
        //     $response = [
        //         'status' => 'failed',
        //         'message' => 'This permit type is currently unavailable.',
        //     ];
        //     return response($response, 200);
        // }

        // WithSoftDelete
        $nextNumber = MovementPermit::withTrashed()->count()+1;
        $mType = MovementPermitType::find($fields['type_id']);
        $mApplicationNumber = $mIssuingBody->alias.'/'.$mType->index_number_prefix.'/'.date('Y').'/'.$nextNumber;
        $paymentId = (string)Str::uuid();
        $mCurrentUser= auth()->user();
        $item = MovementPermit::create([
            'user_id' => $mCurrentUser->id,
            'application_number' => $mApplicationNumber,
            'issuing_body_id' => $fields['issuing_body_id'],
            'type_id' => $fields['type_id'],
            'county_id' => $fields['county_id'],
            'mark' => $fields['mark'],
            'coffee_species_id' => $fields['coffee_species_id'],
            'coffee_form_id' => $fields['coffee_form_id'],
            'number_of_bags' => $fields['number_of_bags'],
            'origin' => $fields['origin'],
            'destination' => $fields['destination'],
            'distance' => $fields['distance'],
            'vehicle_registration_number' => $fields['vehicle_registration_number'],
            'driver_name' => $fields['driver_name'],
            'driver_id_number' => $fields['driver_id_number'],
            'booking_slip' => $mBookingSlip,
            'booking_slip_number' => $fields['booking_slip_number'],
            'payment_id' => $paymentId,
        ]);

        $payment = null;
        if($mIssuingBody->id==1){//County Movement Permit is free of charge
            $nextNumber = Payment::withTrashed()->count()+1;
            // $mInvoiceNumber = 'IN/'.date('Y').'/'.$nextNumber;
            $mInvoiceNumber = 'IN/_//'.date('Y').'/_//'.$nextNumber;
            $mTariffId = 1;
            $payment = Payment::updateOrCreate(['id' => $paymentId],[
                'id' => $paymentId,
                'invoice_number' => $mInvoiceNumber,
                'user_id' => $mCurrentUser->id,
                'amount' => Tariff::find($mTariffId)->amount,
                'format' => 'json',
                'service_id' => 1,
                'tariff_id' => $mTariffId,
            ]);
        }   

        $mType = MovementPermitType::find($fields['type_id']);
        // Notification
        $email = $mCurrentUser->email;
        $subject = 'MovementPermit Application - Acknowledgement';
        $message = "<div>
            <p>We are glad to inform you that your application has been received.</p>
            <p>
                <strong>Application Number:</strong> {$mApplicationNumber} <br>
                <strong>MovementPermit Type:</strong> {$mType->name} <br>
            </p>
        </div>";
        $data = array(
            'name' => $mCurrentUser->name,
            'subject' => $subject,
            'url' => config('app.url').'/permits/show/'.$item->id,
            'btn-text' => 'View',
            'message' => $message,
            'file' => null,
            'file_name' => null
        );
        Mail::to($email)->send(new AlertMail($data));

        $users = User::whereIn('role_id', [2,4])->get();//Compliance/Marketing
        foreach ($users as $key => $mUser) {
            $message = "<div>
                <p>You have an new application to act on.</p>
                <p>
                    <strong>Application Number:</strong> {$item->application_number} <br>
                    <strong>MovementPermit Type:</strong> {$mType->name} <br>
                </p>
            </div>";
            $data = array(
                'name' => $mUser->name,
                'subject' => 'MovementPermit Application - New',
                'url' => config('app.url').'/permits/process/'.$item->id,
                'btn-text' => 'View',
                'message' => $message,
                'file' => null,
                'file_name' => null
            );
            Mail::to($mUser->email)->send(new AlertMail($data));
        }

        $response = [
            'status' => 'success',
            'message' => 'Application submitted successfully',
            'data' => [
                'item' => $item,
                'payment' => $payment,
            ],
        ];
        return response($response, 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return MovementPermit::with(['user','issuingBody','type','county','status','coffeeSpecies','coffeeForm','payment.status'])->find($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $fields = $request->validate([
            'issuing_body_id' => 'required|integer',
            'type_id' => 'required|integer',
            'county_id' => 'nullable|required_if:issuing_body_id,2|integer',
            'mark' => 'nullable|string',
            'coffee_species_id' => 'required|integer',
            'coffee_form_id' => 'required|integer',
            'number_of_bags' => 'required|integer',
            'origin' => 'required|string',
            'destination' => 'required|string',
            'distance' => 'required|integer',
            'vehicle_registration_number' => 'required|string',
            'driver_name' => 'required|string',
            'driver_id_number' => 'required|string',
            'booking_slip' => 'nullable|required_if:issuing_body_id,2|file|mimes:pdf|max:40960',
            'booking_slip_number' => 'nullable|required_if:issuing_body_id,2|string',
        ]);


        // DeleteOld
        $item = MovementPermit::find($id);
        $path_downloads = config('app.paths.file_download');
        $file_url = public_path($path_downloads.$item->booking_slip);
        if(File::exists($file_url)){File::delete($file_url);}

        $path_uploads = config('app.paths.file_upload');
        // Common
        $mBookingSlip=null;
        if ($request->hasFile('booking_slip')){
            $mBookingSlip = time().uniqid().'.'.$request->booking_slip->extension();
            $request->booking_slip->storeAs($path_uploads, $mBookingSlip, 'public');
        }

        $item = MovementPermit::where('id', $id)->update([
            // 'user_id' => $mCurrentUser->id,
            // 'application_number' => $mApplicationNumber,
            'issuing_body_id' => $fields['issuing_body_id'],
            'type_id' => $fields['type_id'],
            'county_id' => $fields['county_id'],
            'mark' => $fields['mark'],
            'coffee_species_id' => $fields['coffee_species_id'],
            'coffee_form_id' => $fields['coffee_form_id'],
            'number_of_bags' => $fields['number_of_bags'],
            'origin' => $fields['origin'],
            'destination' => $fields['destination'],
            'distance' => $fields['distance'],
            'vehicle_registration_number' => $fields['vehicle_registration_number'],
            'driver_name' => $fields['driver_name'],
            'driver_id_number' => $fields['driver_id_number'],
            'booking_slip' => $mBookingSlip,
            'booking_slip_number' => $fields['booking_slip_number'],
            'status_id' => 3,//UnderReview
        ]);

        $mCurrentUser= auth()->user();
        $item = MovementPermit::find($id);
        if($item->issuing_body_id==1){//County Movement Permit is free of charge
            $mTariffId = 1;
            $payment =null;
            $payment = Payment::updateOrCreate(['id' => $item->payment_id],[
                'user_id' => $mCurrentUser->id,
                'amount' => Tariff::find($mTariffId)->amount,
                'format' => 'json',
                'service_id' => 1,
                'tariff_id' => $mTariffId,
            ]);
        }

        $mType = MovementPermitType::find($fields['type_id']);
        // Notification
        $email = $mCurrentUser->email;
        $subject = 'MovementPermit Re-submitted Application - Acknowledgement';
        $message = "<div>
            <p>We are glad to inform you that your application has been received.</p>
            <p>
                <strong>Application Number:</strong> {$item->application_number} <br>
                <strong>MovementPermit Type:</strong> {$mType->name} <br>
            </p>
        </div>";
        $data = array(
            'name' => $mCurrentUser->name,
            'subject' => $subject,
            'url' => config('app.url').'/permits/show/'.$item->id,
            'btn-text' => 'View',
            'message' => $message,
            'file' => null,
            'file_name' => null
        );
        Mail::to($email)->send(new AlertMail($data));

        $users = User::whereIn('role_id', [2,4])->get();//Compliance/Marketing
        foreach ($users as $key => $mUser) {
            $message = "<div>
                <p>You have an re-submitted application to act on.</p>
                <p>
                    <strong>Application Number:</strong> {$item->application_number} <br>
                    <strong>MovementPermit Type:</strong> {$mType->name} <br>
                </p>
            </div>";
            $data = array(
                'name' => $mUser->name,
                'subject' => 'MovementPermit Application - Re-submitted',
                'url' => config('app.url').'/permits/process/'.$item->id,
                'btn-text' => 'View',
                'message' => $message,
                'file' => null,
                'file_name' => null
            );
            Mail::to($mUser->email)->send(new AlertMail($data));
        }

        $response = [
            'status' => 'success',
            'message' => 'Application re-submitted successfully',
            'data' => [
                'item' => $item,
                'payment' => $payment,
            ],
        ];
        return response($response, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $item = MovementPermit::find($id);
            // DeleteOld
            $path_downloads = config('app.paths.file_download');
            $file_url = public_path($path_downloads.$item->booking_slip);
            if(File::exists($file_url)){File::delete($file_url);}
        $item->delete();

        $response = [
            'message' => 'Movement permit removed successfully',
            'data' => $item
        ];
        return response($response, 200);
    }



    /**
     * searchItems
     */
    public function searchItems(Request $request)
    {
        $fields = $request->validate([
            'search_term' => 'required|string'
        ]);

        $mCurrentUser = auth()->user();
        $mCurrentUser->loadMissing('role');

        $term = $fields['search_term'];
        $items = MovementPermit::with(['user','issuingBody','type','county','coffeeSpecies','coffeeForm','status','payment.status'])->when($mCurrentUser->role?->type_id != 1, fn($q) =>
            $q->where('user_id', $mCurrentUser->id)
        )->where(function($query) use($term){
            $query->where('application_number','LIKE','%'.$term.'%');
            $query->orWhere('mark','LIKE','%'.$term.'%');
            $query->orWhere('number_of_bags','LIKE','%'.$term.'%');
            $query->orWhere('origin','LIKE','%'.$term.'%');
            $query->orWhere('destination','LIKE','%'.$term.'%');
            $query->orWhere('driver_name','LIKE','%'.$term.'%');
            $query->orWhere('booking_slip','LIKE','%'.$term.'%');
            $query->orWhereHas('issuingBody', function($q) use ($term) {
                $q->where(function($q) use ($term) {
                    $q->where('name', 'LIKE', '%' . $term . '%');
                    $q->orWhere('alias', 'LIKE', '%' . $term . '%');
                });
            });
            $query->orWhereHas('county', function($q) use ($term) {
                $q->where(function($q) use ($term) {
                    $q->where('name', 'LIKE', '%' . $term . '%');
                    $q->orWhere('id', 'LIKE', '%' . $term . '%');
                });
            });
            $query->orWhereHas('status', function($q) use ($term) {
                $q->where(function($q) use ($term) {
                    $q->where('name', 'LIKE', '%' . $term . '%');
                    $q->orWhere('alias', 'LIKE', '%' . $term . '%');
                });
            });
        })->orderBy('created_at', 'desc')->get();

        $response = [
            'status' => 'success',
            'message' => 'Movement permits search complete',
            'data' => $items
        ];

        return response($response, 200);
    }

    /**
     * unpaginatedItems
     */
    public function unpaginatedItems()
    {
        $issuing_bodies = IssuingBody::orderBy('id', 'asc')->get();
        $movement_permit_types = MovementPermitType::orderBy('id', 'asc')->get();
        $coffee_species = CoffeeSpecies::orderBy('id', 'asc')->get();
        $coffee_forms = CoffeeForm::orderBy('id', 'asc')->get();
        $counties = County::orderBy('id', 'asc')->get();

        $response = [
            'status' => 'success',
            'message' => 'Data retrieved successfully',
            'data' => [
                'issuing_bodies' => $issuing_bodies,
                'movement_permit_types' => $movement_permit_types,
                'coffee_species' => $coffee_species,
                'coffee_forms' => $coffee_forms,
                'counties' => $counties,
            ]
        ];
        return response($response, 200);
    }



    /**
     * filterPermitTypes
     */
    public function filterPermitTypes($issuing_body_id)
    {
        return MovementPermitType::where('issuing_body_id', $issuing_body_id)->orderBy('name', 'asc')->get();
    }

    /**
     * generatePermitPdf
     */
    public function generatePermitPdf($id)
    {
        $item = MovementPermit::with(['user','issuingBody','type','county','status','coffeeSpecies','coffeeForm'])->find($id);
        // return $item;
        // return view('prints.movement-permits.coffee-board-movement-permit-pdf')->with('item', $item);

        $verificationUrl = url(config('app.asset_url').'/api/verify-permit/' . $item->id);
        $qrCode = base64_encode(QrCode::format('svg')->size(150)->margin(1)->generate($verificationUrl));
        $datePrinted = Carbon::now();
        $data = [
            'title' => $item->application_number,
            'item' => $item,
            'qr_code' => $qrCode,
            'date_printed' => $datePrinted,
        ];
        // return $data;
        if($item->issuing_body_id==1){//Coffee Board
            $dompdf = PDF::loadView('prints.movement-permits.coffee-board-movement-permit-pdf', $data)->setPaper('a4', 'potrait');
        }else{//County Government
            $dompdf = PDF::loadView('prints.movement-permits.county-government-movement-permit-pdf', $data)->setPaper('a4', 'potrait');
        }
        $name = preg_replace('/[^A-Za-z0-9_-]/','-',$item->application_number).'- MovementPermit';

        $dompdf->output();
        $dom_pdf = $dompdf->getDomPDF();
        return $dompdf->download($name.'.pdf');
    }

    /**
     * verifyPermit
     */
    public function verifyPermit($id)
    {
        $item = MovementPermit::find($id);
        if($item){
            return "Movement permit is valid";
        }else{
            return "Movement permit is invalid";
        }
    }

}
