<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use App\Models\District;
use App\Models\State;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class AdminController extends Controller
{
    // ── Dashboard (middleware protects this via route group) ───────────────
    public function dashboard(): View
    {
        return view('admin.dashboard', [
            'applicants' => Applicant::with(['stateMaster', 'districtMaster'])->latest()->get(),
            'states'     => State::orderBy('name')->get(['id', 'name']),
        ]);
    }

    // ── Store New Applicant ────────────────────────────────────────────────
    public function store(Request $request): JsonResponse
    {
        $validator = $this->buildValidator($request);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $validated = $validator->validated();

        if (!$this->districtBelongsToState((int) $validated['state_id'], (int) $validated['district_id'])) {
            return response()->json([
                'errors' => ['district_id' => ['Selected district does not belong to the selected state.']],
            ], 422);
        }

        $validated['state']    = State::find($validated['state_id'])?->name;
        $validated['district'] = District::find($validated['district_id'])?->name;

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('applicants', 'public');
        }

        Applicant::create($validated);

        return response()->json([
            'status'  => 'success',
            'message' => 'Applicant created successfully.',
        ]);
    }

    // ── Update Applicant ───────────────────────────────────────────────────
    public function update(Request $request, Applicant $applicant): JsonResponse
    {
        $validator = $this->buildValidator($request, isUpdate: true);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $validated = $validator->validated();

        if (!$this->districtBelongsToState((int) $validated['state_id'], (int) $validated['district_id'])) {
            return response()->json([
                'errors' => ['district_id' => ['Selected district does not belong to the selected state.']],
            ], 422);
        }

        $validated['state']    = State::find($validated['state_id'])?->name;
        $validated['district'] = District::find($validated['district_id'])?->name;

        if ($request->hasFile('photo')) {
            if ($applicant->photo) {
                Storage::disk('public')->delete($applicant->photo);
            }
            $validated['photo'] = $request->file('photo')->store('applicants', 'public');
        }

        $applicant->update($validated);

        return response()->json([
            'status'  => 'success',
            'message' => 'Applicant updated successfully.',
        ]);
    }

    // ── Delete Applicant ───────────────────────────────────────────────────
    public function destroy(Applicant $applicant): JsonResponse
    {
        /* if ($applicant->photo) {
            Storage::disk('public')->delete($applicant->photo);
        } */

        $applicant->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Applicant moved to trash.',
        ]);
    }


   /*  public function restore($id): JsonResponse
    {
        $applicant = Applicant::withTrashed()->findOrFail($id);

        $applicant->restore();

        return response()->json([
            'status' => 'success',
            'message' => 'Applicant restored successfully.'
        ]);
    } */


        /* public function forceDelete($id): JsonResponse
        {
            $applicant = Applicant::withTrashed()->findOrFail($id);

            if ($applicant->photo) {
                Storage::disk('public')->delete($applicant->photo);
            }

            $applicant->forceDelete();

            return response()->json([
                'status' => 'success',
                'message' => 'Applicant permanently deleted.'
            ]);
        } */

    // ── Get Districts by State (AJAX) ──────────────────────────────────────
    public function districts(int $stateId): JsonResponse
    {
        return response()->json([
            'districts' => District::where('state_id', $stateId)
                                   ->orderBy('name')
                                   ->get(['id', 'name']),
        ]);
    }

    // ── Private Helpers ────────────────────────────────────────────────────

    private function buildValidator(Request $request, bool $isUpdate = false)
    {
        return Validator::make($request->all(), [
            'name'        => 'required|string|max:100',
            'email'       => 'required|email|max:150',
            'phone'       => 'required|string|max:15',
            'state_id'    => 'required|exists:states,id',
            'district_id' => 'required|exists:districts,id',
            'photo'       => ($isUpdate ? 'nullable' : 'required') . '|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
    }

    private function districtBelongsToState(int $stateId, int $districtId): bool
    {
        return District::where('id', $districtId)
                       ->where('state_id', $stateId)
                       ->exists();
    }
}
