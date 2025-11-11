<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Task;
use App\Models\WasteRequest;
use App\Models\Report; 
use App\Models\Feedback; 
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage; 
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // ===========================
    // Admin Dashboard
    // ===========================
    public function dashboard()
    {
        $totalCustomers = User::where('role', 'customer')->count();
        $totalWorkers = User::where('role', 'worker')->count();
        $pendingRequests = Task::where('status', 'pending')->count();
        $completedRequests = Task::where('status', 'completed')->count();

        return view('admin.dashboard', compact(
            'totalCustomers',
            'totalWorkers',
            'pendingRequests',
            'completedRequests'
        ));
    }

    // ===========================
    // Manage Customers
    // ===========================
    public function manageCustomers(Request $request) // Inject the Request
    {
        // Start the query, fetching only users with the role 'customer'
        $query = User::where('role', 'customer');

        // Check if a search term is present in the request
        if ($search = $request->input('search')) {
            // Apply filtering: search by name OR email
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', '%' . $search . '%')
                  ->orWhere('email', 'LIKE', '%' . $search . '%');
            });
        }

        // Execute the query and get the results
        $customers = $query->get();
        
        // Pass the filtered customers to the view
        return view('admin.manageCustomers', compact('customers'));
    }
    // ===========================
    // Manage Workers
    // ===========================
    public function manageWorkers(Request $request) // <-- Inject the Request object
    {
        // Start the query, fetching only users with the role 'worker'
        $query = User::where('role', 'worker');

        // Check if a search term is present in the request
        if ($search = $request->input('search')) {
            // Apply filtering: search by name OR email
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', '%' . $search . '%')
                  ->orWhere('email', 'LIKE', '%' . $search . '%');
            });
        }

        // Execute the query and get the results
        $workers = $query->get();
        
        // Pass the filtered workers to the view
        return view('admin.manageWorkers', compact('workers')); // <-- Ensure this points to manageWorkers view
    }

    // ===========================
    // Route Planning
    // ===========================
    public function routePlanning()
    {
        $pendingRequests = WasteRequest::where('status', 'Pending')->get();
        $workers = User::where('role', 'worker')->get();

        // Pass locations as array for map
        $locations = $pendingRequests->map(function ($request) {
            return [
                'id' => $request->id,
                'location' => $request->location,
                'lat' => $request->latitude ?? 7.2906,   // fallback: Kandy center
                'lng' => $request->longitude ?? 80.6337,
                'waste_type' => $request->waste_type,
            ];
        });

        return view('admin.routePlanning', compact('pendingRequests', 'workers', 'locations'));
    }

    // Assign a worker manually
    public function assignWorker(Request $request, $requestId)
    {
        $request->validate([
            'worker_id' => 'required|exists:users,id',
        ]);

        $wasteRequest = WasteRequest::findOrFail($requestId);

        // Create a Task for the assigned worker
        $task = Task::create([
            'customer_id' => $wasteRequest->customer_id,
            'worker_id' => $request->worker_id,
            'location' => $wasteRequest->location,
            'waste_type' => $wasteRequest->waste_type,
            'date' => $wasteRequest->preferred_date ?? Carbon::now()->toDateString(),
            'time' => Carbon::now()->format('H:i:s'),
            'status' => 'assigned',
        ]);

        // Update waste request status
        $wasteRequest->status = 'Assigned';
        $wasteRequest->save();

        return back()->with('success', 'Worker assigned and task created successfully!');
    }

    // Auto-generate routes (demo logic)
    public function generateRoutes()
    {
        $pendingRequests = WasteRequest::where('status', 'Pending')->get();
        $workers = User::where('role', 'worker')->pluck('id')->toArray();

        foreach ($pendingRequests as $index => $request) {
            $assignedWorker = $workers[$index % count($workers)];

            // Create a task for each pending request
            Task::create([
                'customer_id' => $request->customer_id,
                'worker_id' => $assignedWorker,
                'location' => $request->location,
                'waste_type' => $request->waste_type,
                'date' => $request->preferred_date ?? Carbon::now()->toDateString(),
                'time' => Carbon::now()->format('H:i:s'),
                'status' => 'assigned',
            ]);

            // Update waste request status
            $request->status = 'Assigned';
            $request->save();
        }

        return back()->with('success', 'Routes generated and workers assigned!');
    }

    // ===========================
    // Reports with Filtering
    // ===========================
    public function reports(Request $request)
    {
        // Start query on Task model
        $query = Task::query()->with(['worker', 'customer']); // Eager load worker/customer for future use

        // --- FILTERING LOGIC ---

        // 1. Filter by Status (Existing Logic)
        if ($request->has('status') && $request->status != '') {
            // Special handling for the 'Cancelled' pseudo-status if you didn't alter the table
            if ($request->status == 'Cancelled') {
                $query->where('location', 'LIKE', 'Cancelled:%');
            } else {
                $query->where('status', $request->status);
            }
        }

        // 2. Filter by Waste Type (New Logic)
        if ($request->has('waste_type') && $request->waste_type != '') {
            $query->where('waste_type', $request->waste_type);
        }

        // 3. Filter by Date Range (New Logic)
        if ($request->has('date_range') && $request->date_range != '') {
            $range = $request->date_range;
            $today = Carbon::today();
            
            // Define the date boundaries based on the selected range
            switch ($range) {
                case 'today':
                    $query->whereDate('date', $today);
                    break;
                case 'week':
                    $query->whereBetween('date', [$today->startOfWeek(), $today->endOfWeek()]);
                    break;
                case 'month':
                    $query->whereBetween('date', [$today->startOfMonth(), $today->endOfMonth()]);
                    break;
                case 'past_30_days':
                    $query->where('date', '>=', Carbon::now()->subDays(30));
                    break;
            }
        }
        
        // --- DATA FETCHING ---
        
        $collections = $query->latest('date')->get(); // Get the filtered tasks, ordered newest first

        // Get unique waste types for the filter dropdown
        $wasteTypes = Task::select('waste_type')->distinct()->pluck('waste_type');
        
        // Count totals
        $totalCustomers = User::where('role', 'customer')->count();
        $totalWorkers = User::where('role', 'worker')->count();
        $totalCollections = Task::where('status', 'completed')->count(); // Total COMPLETED tasks are 'collections'
        $pendingRequests = Task::where('status', 'pending')->count();

        return view('admin.reports', compact(
            'collections',
            'totalCustomers',
            'totalWorkers',
            'totalCollections',
            'pendingRequests',
            'wasteTypes' // Pass the unique waste types to the view
        ));
    }

    // ===========================
    // 1. Submit a Complain (Admin View)
    // ===========================
public function viewComplains()
    {
        // 1. Fetch all available workers for the assignment dropdown
        $workers = User::where('role', 'worker')->get(['id', 'name']);

        // 2. Fetch all reports (complaints) from customers, eager load user and worker (if already assigned)
        // Assuming your 'reports' table has a 'worker_id' column and a 'status' column (e.g., 'Pending', 'Assigned')
        $complains = Report::with('user', 'bin', 'worker')->latest()->get(); 
        
        return view('admin.complains', compact('complains', 'workers'));
    }

    // ===========================
    // NEW: Assign Worker to Complaint Action
    // ===========================
    public function assignWorkerToComplaint(Request $request, $complaintId)
    {
        $request->validate([
            'worker_id' => 'required|exists:users,id',
        ]);

        $complaint = Report::findOrFail($complaintId); // Find the specific complaint

        // Update the complaint/report record
        $complaint->worker_id = $request->worker_id;
        $complaint->status = 'Assigned'; // Set a status like 'Assigned' or 'In Progress'
        $complaint->save();

        // OPTIONAL: Create a corresponding Task for the worker for better tracking, 
        // similar to what you do in routePlanning/assignWorker.
        /*
        Task::create([
             'customer_id' => $complaint->user_id,
             'worker_id' => $request->worker_id,
             'location' => 'Bin ID: ' . $complaint->bin_id, // Or get actual location details from bin model
             'waste_type' => 'MAINTENANCE: ' . $complaint->issue_type,
             'date' => Carbon::now()->toDateString(),
             'time' => Carbon::now()->format('H:i:s'),
             'status' => 'assigned',
        ]);
        */

        return back()->with('success', 'Worker assigned to complaint ID ' . $complaint->id . ' successfully!');
    }

    // ===========================
    // 2. Terms & Conditions (Policy Management)
    // ===========================
    private $policyFile = 'policies/terms_and_conditions.txt';

    public function managePolicies()
    {
        // Load policy content from storage (or database)
        $policyContent = Storage::exists($this->policyFile)
            ? Storage::get($this->policyFile)
            : 'Enter policy content here, including details about coins and Keells goods pack.';

        return view('admin.policies', compact('policyContent'));
    }

    public function updatePolicies(Request $request)
    {
        $request->validate([
            'policy_content' => 'required|string',
        ]);

        // Save policy content to a file (or update in the database)
        Storage::put($this->policyFile, $request->policy_content);

        return back()->with('success', 'Policy updated successfully!');
    }

    // ===========================
    // 3. Your Thoughts (Customer Feedbacks)
    // ===========================
    public function viewFeedbacks()
    {
        // Fetch all feedbacks
        // Assuming you have a Feedback model; using a mock array if not.
        $feedbacks = Feedback::with('user')->latest()->get(); 
        
        return view('admin.feedbacks', compact('feedbacks'));
    }

    // ===========================
    // 4. Setting (System Settings)
    // ===========================
    public function systemSettings()
    {
        // Placeholder: Retrieve settings from a configuration file or database
        $settings = $this->getSystemSettings();

        return view('admin.settings', compact('settings'));
    }

    public function updateSystemSettings(Request $request)
    {
        $request->validate([
            'theme_mode' => 'required|in:light,dark,system',
            'default_language' => 'required|in:en,si,ta',
            // Note: Checkboxes often send '1' or nothing. We will normalize it.
        ]);

        // 1. Get the current settings (or defaults)
        $settings = $this->getSystemSettings();

        // 2. Update the settings with incoming data
        $settings['theme_mode'] = $request->theme_mode;
        $settings['default_language'] = $request->default_language;
        // Normalize checkbox: if 'email_alerts' is present in request, it's true (1); otherwise, false (0).
        $settings['email_alerts'] = $request->has('email_alerts'); 

        // 3. Save the updated settings (e.g., to a JSON file or database table)
        // In a real application, you would save this to a database settings table.
        // For simplicity, we'll just simulate success for now.
        
        // Example of saving logic (e.g., to a JSON file):
        // Storage::put('settings/system.json', json_encode($settings)); 

        return redirect()->route('admin.settings')->with('success', 'System settings updated successfully!');
    }

    // Helper function to simulate retrieving settings (since you were passing a hardcoded array)
    private function getSystemSettings()
    {
        // Retrieve from file/DB here, or use the hardcoded defaults
        return [
            'coin_rate_per_kg' => 10,
            'free_pack_coins' => 500,
            'app_version' => '1.2.0',
            'theme_mode' => 'light',
            'default_language' => 'en',
            'email_alerts' => true,
        ];
    }

    // ===================================
    // Worker CRUD Operations
    // ===================================

    // Show the Add New Worker form (or handle the creation view)
    public function createWorker()
    {
        return view('admin.createWorker');
    }

    // Store a new worker
    public function storeWorker(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'nullable|string|max:20',
            'address' => 'required|string|max:500',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'address' => $request->address,
            'role' => 'worker', // Set the role explicitly
        ]);

        return redirect()->route('admin.workers')->with('success', 'New worker added successfully!');
    }

    // Show the Edit Worker form
    public function editWorker(User $worker)
    {
        // Ensure only workers can be edited via this route (optional safety check)
        if ($worker->role !== 'worker') {
             return redirect()->route('admin.workers')->with('error', 'Cannot edit this user type.');
        }
        return view('admin.editWorker', compact('worker'));
    }

    // Update worker details
    public function updateWorker(Request $request, User $worker)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $worker->id,
            'password' => 'nullable|string|min:8|confirmed',
            'phone' => 'nullable|string|max:20',
            'address' => 'required|string|max:500',
        ]);

        $updateData = $request->only('name', 'email', 'phone', 'address');

        if ($request->password) {
            $updateData['password'] = Hash::make($request->password);
        }

        $worker->update($updateData);

        return redirect()->route('admin.workers')->with('success', 'Worker details updated successfully!');
    }

    // Delete a worker
    public function deleteWorker(User $worker)
    {
        if ($worker->role !== 'worker') {
             return redirect()->route('admin.workers')->with('error', 'Cannot delete this user type.');
        }
        
        // Optionally delete associated tasks/requests first, or set worker_id to null
        // For simplicity here, we only delete the user.
        $worker->delete();

        return redirect()->route('admin.workers')->with('success', 'Worker deleted successfully!');
    }

    public function viewWorker(User $worker)
{
    // Safety check to ensure we are viewing a worker
    if ($worker->role !== 'worker') {
         return redirect()->route('admin.workers')->with('error', 'Invalid worker profile.');
    }

    // Eager load assignedTasks and, critically, the customer relationship on those tasks
    $assignedTasks = $worker->assignedTasks()
        ->with('customer') // <-- ADD THIS LINE to eager load the customer name
        ->latest()
        ->take(10)
        ->get();

    // Fetch all tasks for stats calculation efficiently
    $allTasks = $worker->assignedTasks; 
    // NOTE: For performance on very large databases, you might optimize these stats with separate DB queries:
    // $completedCount = $worker->assignedTasks()->where('status', 'completed')->count();
    // $totalWeight = $worker->assignedTasks()->sum('weight_kg');


    return view('admin.viewWorker', compact('worker', 'assignedTasks', 'allTasks'));
    // Pass the full collection of tasks (allTasks) for stats calculation in the blade file.
}
}
