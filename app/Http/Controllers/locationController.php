namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LocationController extends Controller
{
    public function getOfficeTypes($state)
    {
        $data = DB::table('locations')
            ->where('state', $state)
            ->select('office_type')
            ->distinct()
            ->pluck('office_type');

        return response()->json($data);
    }

    public function getOfficeNames($state, $officeType)
    {
        $data = DB::table('locations')
            ->where('state', $state)
            ->where('office_type', $officeType)
            ->pluck('office_name');

        return response()->json($data);
    }
}
