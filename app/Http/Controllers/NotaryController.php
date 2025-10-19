<?php

namespace App\Http\Controllers;

use App\Models\Notary;
use Illuminate\Http\Request;

class NotaryController extends Controller
{
    /**
     * عرض الصفحة الرئيسية
     */
    public function home()
    {
        return view('home');
    }
    /**
     * عرض قائمة الأمناء الشرعيين
     */
    public function index()
    {
        $notaries = Notary::orderBy('first_name')
                         ->orderBy('second_name')
                         ->orderBy('third_name')
                         ->orderBy('fourth_name')
                         ->orderBy('family_name')
                         ->get();
        return view('notaries.index', compact('notaries'));
    }

    /**
     * عرض تفاصيل أمين معين
     */
    public function show($id)
    {
        $notary = Notary::findOrFail($id);
        return view('notaries.show', compact('notary'));
    }

    /**
     * البحث في الأمناء
     */
    public function search(Request $request)
    {
        $query = $request->get('q');
        
        $notaries = Notary::where('first_name', 'LIKE', "%{$query}%")
            ->orWhere('second_name', 'LIKE', "%{$query}%")
            ->orWhere('third_name', 'LIKE', "%{$query}%")
            ->orWhere('fourth_name', 'LIKE', "%{$query}%")
            ->orWhere('family_name', 'LIKE', "%{$query}%")
            ->orWhere('id_number', 'LIKE', "%{$query}%")
            ->orWhere('workplace', 'LIKE', "%{$query}%")
            ->orWhere('address', 'LIKE', "%{$query}%")
            ->orderBy('first_name')
            ->orderBy('second_name')
            ->orderBy('third_name')
            ->orderBy('fourth_name')
            ->orderBy('family_name')
            ->get();
            
        return view('notaries.index', compact('notaries', 'query'));
    }
}
