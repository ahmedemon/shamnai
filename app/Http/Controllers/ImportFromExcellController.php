<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\User;
use App\Models\GroupUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Imports\ExcelDataImport;
use App\Models\Conversation;
use App\Models\Role;
use App\Repositories\GroupRepository;
use App\Repositories\UserRepository;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;

class ImportFromExcellController extends Controller
{
    /** @var GroupRepository */
    private $groupRepository;

    /** @var UserRepository */
    private $userRepository;

    /**
     * Create a new controller instance.
     */
    public function __construct(GroupRepository $groupRepo, UserRepository $userRepo)
    {
        $this->groupRepository = $groupRepo;
        $this->userRepository = $userRepo;
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,txt'
        ]);

        $file = $request->file('file');
        $handle = fopen($file, 'r');
        $headerSkipped = false;

        // Read all rows into an array
        $rows = [];
        while (($row = fgetcsv($handle, 1000, ',')) !== FALSE) {
            if (!$headerSkipped) {
                $headerSkipped = true; // Skip header
                continue;
            }
            $rows[] = $row;
        }
        fclose($handle);

        // Split into chunks of 300
        $chunks = array_chunk($rows, 300);
        $suffixes = ['one', 'two', 'three', 'four', 'five', 'six', 'seven', 'eight', 'nine', 'ten']; // Add more if needed

        foreach ($chunks as $index => $chunk) {
            // Base group name from the first row of this chunk
            $baseGroupName = trim($chunk[0][4]);
            $groupName = $baseGroupName . ' ' . $suffixes[$index] ?? ($index + 1);

            // Create group
            $groupData = [
                'users' => [],
                'name' => $groupName,
                'group_type' => Group::TYPE_OPEN,
                'privacy' => Group::PRIVACY_PUBLIC,
                'created_by' => getLoggedInUserId(),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ];

            if (property_exists($this, 'groupRepository') && method_exists($this->groupRepository, 'store')) {
                $group = $this->groupRepository->store($groupData);
            } else {
                $group = Group::firstOrCreate(
                    ['name' => $groupName],
                    [
                        'created_by' => getLoggedInUserId(),
                        'updated_at' => Carbon::now(),
                        'created_at' => Carbon::now()
                    ]
                );
            }

            // Insert users for this chunk
            foreach ($chunk as $row) {
                $username = str_replace('@gmail.com', '', trim($row[1])) . '@gmail.com';
                $password = trim($row[2]);
                $phone = trim($row[5]);

                $user = User::firstOrCreate(
                    ['email' => $username],
                    [
                        'name' => $username,
                        'phone' => $phone,
                        'password' => Hash::make($password),
                        'show_p' => $password,
                        'email_verified_at' => now(),
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now()
                    ]
                );
                $this->userRepository->assignRoles($user, ['role_id' => Role::MEMBER_ROLE]);

                GroupUser::firstOrCreate([
                    'group_id' => $group->id,
                    'user_id' => $user->id
                ], [
                    'role' => '1',
                    'added_by' => getLoggedInUserId(),
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now()
                ]);
            }

            // Add conversation for this group
            Conversation::create([
                'to_id' => $group->id,
                'to_type' => Group::class,
                'message' => 'Super Admin added some users',
                'status' => 0,
                'message_type' => 9,
                'file_name' => null,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
                'reply_to' => null,
                'url_details' => null,
            ]);
        }

        return response()->json(['message' => 'Import successful']);
    }
}
