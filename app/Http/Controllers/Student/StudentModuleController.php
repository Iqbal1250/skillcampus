<?php 
namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Module;
use Illuminate\Http\Request;

class StudentModuleController extends Controller
{

    public function start(Module $module)
    {
        auth()->user()->modules()->syncWithoutDetaching([
            $module->id => [
                'is_completed' => 1,
                'completed_at' => now(),
            ]
        ]);

        return redirect('/student/modules/'.$module->id.'/learn')
            ->with('success', 'Modul telah ditandai selesai.');

    }
}
