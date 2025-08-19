<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
// use Spatie\Permission\Contracts\Role;
use Spatie\Permission\Models\Role;


class AuthController extends Controller
{
    //

    public function login(Request $request)
    {
        try {
            $credentials = $request->only('email', 'password');
            $user = \App\Models\User::where('email', $credentials['email'])->first();

            if (!$user) {
                return redirect()->back()->withErrors([
                    'login' => 'Invalid email address.'
                ]);
            }

            if (!Hash::check($credentials['password'], $user->password)) {
                return redirect()->back()->withErrors([
                    'login' => 'Incorrect password.'
                ]);
            }

            if ($user->status !== 'Active') {
                return redirect()->back()->withErrors([
                    'login' => 'Your account is inactive. Please contact the administrator.'
                ]);
            }

            Auth::login($user);
            return redirect()->route('home');

        } catch (\Exception $e) {
            return redirect()->back()->withErrors([
                'login' => 'An error occurred while processing your request. Please try again later.'
            ]);
        }
    }


    //Register
    public function register(Request $request)
    {
        // Validate the request
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|confirmed|min:6',
        ]);

        // Create the new user
        $user = User::create([
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'password' => Hash::make($validatedData['password']),
        ]);

        // Assign the 'demo' role if it exists
        $role = Role::where('name', 'demo')->first();
        if ($role) {
            $user->assignRole($role);
        } else {
            // Optionally create the role if it doesn't exist
            $role = Role::create(['name' => 'demo']);
            $user->assignRole($role);
        }

        // Redirect to login page with success message
        return redirect()->route('login')->with('success', 'Registration successful! Please log in.');

        // Assign default permissions if required (uncomment and implement if needed)
        // $defaultPermissions = User::UserDefaultPermission();
        // $user->givePermissionTo($defaultPermissions);

        // Redirect to login page with success message
        // return redirect()->route('login')->with('success', 'Registration successful! Please log in.');
    }




    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');

    }
}




//MAM CODE
// public function readyToDispatch($id)
// {
//     try {
//         // Load the plan with related data
//         $plan = Plan::with([
//             'client',
//             'coil',
//             'grade',
//             'processes.crsCuts.underProductionCuts' => fn($query) => $query->where('cut_type', 'crs')->where('dispatch_status', 'Pending'),
//             'processes.ctlCuts.underProductionCuts' => fn($query) => $query->where('cut_type', 'ctl')->where('dispatch_status', 'Pending'),
//             'processes.crsCuts',
//             'processes.ctlCuts',
//             'dispatches',
//         ])->findOrFail($id);

//         // Collect all cuts (CTL first, then CRS) into a single array
//         $cuts = [];
//         $totalProdWeight = 0;
//         $crsCutsToRemove = []; // Track CRS cuts to remove based on crs_bal_weight

//         // Step 1: Collect all CTL cuts
//         foreach ($plan->processes as $process) {
//             if ($process->process_type === 'ctl') {
//                 foreach ($process->ctlCuts as $cut) {
//                     $underProduction = $cut->underProductionCuts->first();
//                     if (!$underProduction) {
//                         continue; // Skip if no pending UnderProductionCut
//                     }

//                     // Store crs_id for later CRS cut filtering
//                     if (!is_null($cut->crs_id) && ($cut->crsCut && ($cut->crsCut->crs_bal_weight ?? 0) <= 0)) {
//                         $crsCutsToRemove[] = $cut->crs_id;
//                     }

//                     // Fetch packet data from ctl_packing_list
//                     $packingList = \App\Models\CtlPackingList::where('plan_id', $plan->id)
//                         ->where('cut_id', $cut->ctl_cut_id)
//                         ->first();

//                     if (!$packingList) {
//                         continue; // Skip if no packing list entry
//                     }

//                     // Packet data
//                     $completePerPacketQty = $packingList->per_packet_qty ?? 0;
//                     $partialPerPacketQty = $packingList->partial_packet_qty ?? 0;
//                     $completePacketCount = $packingList->complete_packet_count ?? 0;
//                     $partialPacketCount = $packingList->partial_packet_count ?? 0;
//                     $completePacketWt = $packingList->complete_packet_wt ?? 0;
//                     $partialPacketWt = $packingList->partial_packet_wt ?? 0;

//                     // Calculate dispatched packets (assumed logic; adjust based on your dispatch tracking)
//                     // For this example, assume dispatched packets are tracked in a separate logic or table
//                     // Here, we assume all packets are available unless dispatched (simplified)
//                     $remainingCompletePackets = $completePacketCount; // Adjust with actual dispatched count
//                     $remainingPartialPackets = $partialPacketCount;  // Adjust with actual dispatched count

//                     // Skip fully dispatched CTL cuts
//                     if ($remainingCompletePackets == 0 && $remainingPartialPackets == 0) {
//                         $underProduction->dispatch_status = 'dispatched';
//                         $underProduction->save();
//                         continue;
//                     }

//                     // Calculate weight per unit for gross weight calculation
//                     $weightPerUnit = ($underProduction->prod_qty > 0) ? ($underProduction->prod_weight / $underProduction->prod_qty) : 0.001;

//                     // Include CTL cut
//                     $cuts[] = [
//                         'process_id' => $process->process_id,
//                         'process_type' => $process->process_type,
//                         'cut_id' => $cut->ctl_cut_id,
//                         'cut_width' => $cut->cut_width,
//                         'cut_length' => $cut->cut_length,
//                         'quantity' => $underProduction->prod_qty ?? 0,
//                         'prod_weight' => $underProduction->prod_weight ?? 0,
//                         'complete_per_packet_qty' => $completePerPacketQty,
//                         'remaining_complete_packets' => $remainingCompletePackets,
//                         'partial_per_packet_qty' => $partialPerPacketQty,
//                         'remaining_partial_packets' => $remainingPartialPackets,
//                         'complete_packet_wt' => $completePacketWt,
//                         'partial_packet_wt' => $partialPacketWt,
//                         'weight_per_unit' => $weightPerUnit,
//                         'balance_weight' => $cut->ctl_bal_weight ?? 0,
//                         'scrap' => \App\Models\Scrap::where('process_id', $process->process_id)
//                             ->where('process_type', 'ctl')
//                             ->where('cut_id', $cut->ctl_cut_id)
//                             ->first(),
//                         'show_checkbox' => true,
//                         'new_plan_id' => null,
//                     ];
//                     $totalProdWeight += $underProduction->prod_weight ?? 0;
//                 }
//             }
//         }

//         // Step 2: Collect CRS cuts, excluding those marked for removal
//         foreach ($plan->processes as $process) {
//             if ($process->process_type === 'crs') {
//                 foreach ($process->crsCuts as $cut) {
//                     $underProduction = $cut->underProductionCuts->first();
//                     if (!$underProduction) {
//                         continue; // Skip if no pending UnderProductionCut
//                     }

//                     // Skip CRS cut if its crs_cut_id is in crsCutsToRemove
//                     if (in_array($cut->crs_cut_id, $crsCutsToRemove)) {
//                         $underProduction->dispatch_status = 'dispatched';
//                         $underProduction->save();
//                         continue;
//                     }

//                     // Check if CRS cut exists in plan_history
//                     $planHistory = \App\Models\PlanHistory::where('crs_cut_id', $cut->crs_cut_id)
//                         ->whereNull('deleted_at')
//                         ->first();

//                     // Determine if CRS cut has dependent CTL cuts
//                     $hasDependentCtl = \App\Models\PlanCtlCut::where('crs_id', $cut->crs_cut_id)
//                         ->exists();

//                     // Calculate balance weight for independent CRS cuts
//                     $balanceWeight = $cut->crs_bal_weight ?? 0;
//                     $prodWeight = $underProduction->prod_weight ?? 0;
//                     if (!$hasDependentCtl) {
//                         $prodQty = $underProduction->prod_qty ?? 0;
//                         $totalQty = $cut->quantity ?? 1; // Avoid division by zero
//                         $totalWeight = $cut->weight ?? 0;
//                         $isScrap = \App\Models\Scrap::where('process_id', $process->process_id)
//                             ->where('process_type', 'crs')
//                             ->where('cut_id', $cut->crs_cut_id)
//                             ->exists();

//                         if ($isScrap || $prodQty >= $totalQty) {
//                             if ($cut->crs_bal_weight == 0) {
//                                 $balanceWeight = 0;
//                             }
//                             // Set to 0 if scrap or fully produced
//                             $prodWeight = $underProduction->prod_weight ?? 0;
//                         } else {
//                             $balanceWeight = $totalQty > 0 ? ($totalWeight * (1 - $prodQty / $totalQty)) : $totalWeight;
//                             $prodWeight = $cut->crs_bal_weight ?? 0;
//                         }
//                     }

//                     // Include CRS cut
//                     $cuts[] = [
//                         'process_id' => $process->process_id,
//                         'process_type' => $process->process_type,
//                         'cut_id' => $cut->crs_cut_id,
//                         'cut_width' => $cut->cut_width,
//                         'quantity' => $underProduction->prod_qty ?? 0,
//                         'prod_weight' => $prodWeight,
//                         'gross_weight' => $underProduction->gross_weight ?? 0,
//                         'balance_weight' => $balanceWeight,
//                         'scrap' => \App\Models\Scrap::where('process_id', $process->process_id)
//                             ->where('process_type', 'crs')
//                             ->where('cut_id', $cut->crs_cut_id)
//                             ->first(),
//                         'show_checkbox' => true,
//                         'new_plan_id' => $planHistory ? $planHistory->new_plan_id : null,
//                     ];
//                     $totalProdWeight += $underProduction->prod_weight ?? 0;
//                 }
//             }
//         }

//         // Determine if the plan is fully dispatched
//         $isFullyDispatched = !\App\Models\UnderProductionCut::where('plan_id', $plan->id)
//             ->where('dispatch_status', 'Pending')
//             ->exists();

//         // Log cuts for debugging
//         \Log::info('Dispatch cuts loaded', [
//             'plan_id' => $id,
//             'cuts_count' => count($cuts),
//             'total_prod_weight' => $totalProdWeight,
//             'is_fully_dispatched' => $isFullyDispatched,
//         ]);

//         return view('admin.dispatch.dispatch', compact('plan', 'cuts', 'totalProdWeight', 'isFullyDispatched'));
//     } catch (\Exception $e) {
//         \Log::error('Failed to load dispatch page', [
//             'plan_id' => $id,
//             'error' => $e->getMessage(),
//             'trace' => $e->getTraceAsString(),
//         ]);
//         return redirect()->back()->with('error', 'Failed to load dispatch page: ' . $e->getMessage());
//     }
// }
