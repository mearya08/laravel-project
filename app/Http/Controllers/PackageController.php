<?php

namespace App\Http\Controllers;
use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;


class PackageController extends Controller
{

 // ____________________ADMIN_______________________

    public function index()
    {
        $packages = Package::all();
        return view('admin.packages.index', compact('packages'));
    }

    public function create()
    {
        return view('admin.packages.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'package_name' => 'required|string|max:255',
            'price' => 'required|string',
            'days' => 'required|string',
            'offer' => 'required|string',
            'image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $imageName = time() . '.' . $request->file('image')->extension();
        $request->file('image')->move(public_path('img'), $imageName);

        Package::create([
            'package_name' => $request->package_name,
            'price' => $request->price,
            'days' => $request->days,
            'offer' => $request->offer,
            'img_name' => 'img/' . $imageName,
        ]);

        return redirect()->route('admin.package.index')->with('success', 'Package uploaded successfully.');
    }

    public function edit($id)
    {
        $package = Package::findOrFail($id);
        return view('admin.packages.edit', compact('package'));
    }

    public function update(Request $request, $id)
    {
        $package = Package::findOrFail($id);

        $request->validate([
            'package_name' => 'required|string|max:255',
            'price' => 'required|string',
            'days' => 'required|string',
            'offer' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = [
        'package_name' => $request->package_name,
        'price' => $request->price,
        'days' => $request->days,
        'offer' => $request->offer,
       ];


        if ($request->hasFile('image')) {
        if ($package->img_name && file_exists(public_path($package->img_name))) {
            unlink(public_path($package->img_name));
        }

        $imageName = time() . '.' . $request->file('image')->extension();
        $request->file('image')->move(public_path('img'), $imageName);
        $data['img_name'] = 'img/' . $imageName;
        
        }

        $package->update($data);

        return redirect()->route('admin.package.index')->with('success', 'Package updated successfully.');
    }

    public function destroy($id)
    {
        $package = Package::findOrFail($id);

        if ($package->img_name && file_exists(public_path($package->img_name))) {
        unlink(public_path($package->img_name));
        }

        $package->delete();
        return redirect()->route('admin.package.index')->with('success', 'Package deleted successfully.');
    }




// ______________________USER_____________________

    public function userPackages(Request $request)
    {
        $search = $request->query('search');

        $packages = Package::when($search, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $q->where('package_name', 'LIKE', "%{$search}%")
                ->orWhere('offer', 'LIKE', "%{$search}%")
                ->orWhere('days', 'LIKE', "%{$search}%");
            });
        })->get();

        return view('user.package', compact('packages'));
    }
    
  
}
