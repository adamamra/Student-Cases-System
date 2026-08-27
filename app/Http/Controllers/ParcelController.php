<?php

namespace App\Http\Controllers;

use App\Models\Organization;
use App\Models\Parcel;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;

class ParcelController extends Controller
{
    public function create()
    {
        if (auth('organization')->check()) {
            abort(403);
        }

        $organizations = Organization::where('is_approved', true)
            ->orderBy('name')
            ->get(['id', 'name']);

        // Get users with 'delivery' role (مندوب توصيل)
        $deliveryRole = Role::where('name', 'delivery')->first();
        $deliveryAgents = [];
        if ($deliveryRole) {
            $deliveryAgents = User::whereHas('roles', function($query) use ($deliveryRole) {
                $query->where('role_id', $deliveryRole->id);
            })->where('is_approved', true)->get(['id', 'name', 'phone']);
        }

        // الكليات التسع
        $colleges = [
            'عمادة البحث العلمي والمكتبات',
            'كلية الطب',
            'كلية الهندسة وتكنولوجيا المعلومات',
            'عمادة الدراسات العليا',
            'كلية العلوم الطبية',
            'كلية العلوم الإدارية والمالية',
            'كلية العلوم السياسية',
            'كلية القانون',
            'كلية الدراسات المتوسطة',
        ];

        return view('parcels.create', compact('organizations', 'deliveryAgents', 'colleges'));
    }

    public function store(Request $request)
    {
        if (auth('organization')->check()) {
            abort(403);
        }

        $validated = $request->validate([
            'student_name' => 'required|string|max:255',
            'student_number' => 'required|string|max:50',
            'organization_id' => 'required|exists:organizations,id,is_approved,1',
            'college' => 'required|string|max:255',
            'case_title' => 'required|string|max:255',
            'case_content' => 'required|string',
        ], [
            'student_name.required' => 'اسم الطالب مطلوب',
            'student_number.required' => 'رقم الطالب الجامعي مطلوب',
            'organization_id.required' => 'يرجى اختيار الدائرة',
            'organization_id.exists' => 'الدائرة المحددة غير صالحة',
            'college.required' => 'الكلية مطلوبة',
            'case_title.required' => 'عنوان القضية مطلوب',
            'case_content.required' => 'محتوى القضية مطلوب',
        ]);

        $user = $request->user();

        $parcel = Parcel::create($validated + [
            'user_id' => $user->id,
            'organization_id' => $validated['organization_id'],
            'sender_name' => $user->name ?? null,
            'sender_phone' => $user->phone ?? null,
            'sender_id_number' => $user->id_number ?? null,
            'sender_address' => $user->branch_name ?? null,
        ]);

        return redirect()->route('parcels.show', $parcel->serial_number)
            ->with('success', 'تم إنشاء طلب القضية الطلابية بنجاح');
    }

    public function show(Request $request, $serialNumber = null)
    {
        // If serial number is in the request (from search form), redirect to the show route
        if ($request->has('serial_number')) {
            return redirect()->route('parcels.show', $request->serial_number);
        }

        // If no serial number is provided, show the search form
        if (!$serialNumber) {
            return $this->deliverForm();
        }

        $parcel = Parcel::where('serial_number', $serialNumber)->firstOrFail();
        return view('parcels.show', compact('parcel'));
    }

    public function deliverForm()
    {
        abort(403);
    }

    public function deliver(Request $request, $serialNumber)
    {
        abort(403);
    }
}
