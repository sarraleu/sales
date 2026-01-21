<?php

namespace App\Http\Controllers\Api;

use App\Models\PlageHoraire;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;


class PlageHoraireController extends Controller
{
   
    public function index()
    {
         return PlageHoraire::all();
    }

    
    public function store(Request $request)
    { 
         $validated = $request->validate(
            [
                'code' => 'required|unique:plage_horaires,code',
                'description' => 'required|string|max:255',
            ],
            [
                'code.required' => 'حقل الكود فارغ',
                'code.unique' => 'هذا الكود موجود مسبقًا',

                'description.required' => 'وصف الفترة الزمنية إجباري',
            ]
        );
        return PlageHoraire::create($request->all());
    }

   
    public function show($id)
    {
       return $plageHoraire;
    }

    public function update(Request $request, $id)
    {
         $validated = $request->validate(
            [
                'code' => 'required|string|max:50',
                'description' => 'required|string|max:255',
            ],
            [
                
                'code.required' => 'حقل الكود فارغ',
                'code.unique' => 'هذا الكود موجود مسبقًا',

                'description.required' => 'وصف الفترة الزمنية إجباري',
            ]
        );
       $plageHoraire->update($request->all());
        return $plageHoraire;
    }

   
    public function destroy($id)
    {
         $plageHoraire->delete();
        return 'deleted';
    }
}
