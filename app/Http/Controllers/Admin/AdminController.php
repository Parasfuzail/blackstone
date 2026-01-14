<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Category;
use App\Models\Unit;
use App\Models\ProjectType;
use App\Models\LeadSource;
use App\Models\Duration;
use App\Models\TodoType;
use App\Models\Department;
use App\Models\FinanceCompany;
use App\Models\CompanyTenure;
use App\Models\SubCategory;
use App\Models\Questionnaire;
use App\Models\CompanySetting;
use App\Models\CompanyLocation;

class AdminController extends Controller
{
    public function dashboard() { 
        return view( 'admin.dashboard' );
    }
    public function customer(){ 
        return view( 'admin.customers' );
    }
    public function estimate () { 
        return view( 'admin.estimates' );
    }
    public function users () { 
        return view( 'admin.users' );
    }
    public function roles () { 
        return view('admin.roles');
    }
    public function editRoles () { 
        return view( 'admin.editroles' );
    }
     public function addRoles () { 
        return view( 'admin.addroles' );
    }
    public function termConditions () {
        return view( 'admin.terms-and-conditions' );
    }
    public function companySettings () {
        
        $data['companySettings'] = CompanySetting::first();
        $data['companyLocations'] = CompanyLocation::all();
        
        return view( 'admin.company-settings', $data);
    }
    
    public function globalUnit () {
        $data[ 'units' ] = Unit::orderBy( 'created_at', 'DESC' )->get();
        return view( 'admin.unit', $data );
    }
    public function addUnit ( Request $request ) {
        try {
            $validator = Validator::make($request->all(), [
                'unit_name' => 'required|string|max:255',
            ]);
                    
            if ( $validator->fails() ) {
                return response()->json([ 'errors' => $validator->errors() ], 400 );
            } else {
                 Unit::create([
                'unit_name' => $request->unit_name,
            ]);
    
            return redirect()->back()->with( 'success', 'Unit added successfully!' );
            }
        } catch ( \Exception $e ) {
             return response()->json([ 'error' => 'Failed to add unit', 'details' => $e->getMessage()], 500 );
        }
    }
    
    public function editUnit ( Request $request, $id ) {
        try {
            $unit = Unit::findOrFail( $id );
        
         if ( $request->filled( 'unit_name' ) ) {
            $unit->unit_name = $request->unit_name;
        }
        $unit->save();
    
        return redirect()->back()->with( 'success', 'Unit updated successfully.' );
        } catch ( \Exception $e ) {
             return response()->json([ 'error' => 'Failed to add project type', 'details' => $e->getMessage()], 500 );
        }
    }
    
    public function deleteUnit ( $id ) {
        $deleteUnit = unit::findOrFail( $id );
    
        $deleteUnit->delete();
    
        return redirect()->back()->with( 'success', 'unit deleted successfully.' );
    }
    public function projectType () {
        $data[ 'projectTypes' ] = ProjectType::orderBy( 'created_at', 'DESC' )->get();
        return view( 'admin.project-type', $data );
    }
    public function addProjectType ( Request $request ) {
        try {
            $validator = Validator::make($request->all(), [
                'project_name' => 'required|string|max:255',
            ]);
                    
            if ( $validator->fails() ) {
                return response()->json([ 'errors' => $validator->errors() ], 400 );
            } else {
                 ProjectType::create([
                'project_name' => $request->project_name,
            ]);
                return redirect()->back()->with( 'success', 'Project type added successfully!' );
            }
        } catch ( \Exception $e ) {
             return response()->json([ 'error' => 'Failed to add project type', 'details' => $e->getMessage()], 500 );
        }
    }
    
    public function editProjectType ( Request $request, $id ) {
        try {
              $editproject = ProjectType::findOrFail( $id );
        
         if ( $request->filled( 'project_name' ) ) {
            $editproject->project_name = $request->project_name;
        }
        $editproject->save();
    
        return redirect()->back()->with( 'success', 'Project type updated successfully.' );
            
        } catch ( \Exception $e ) {
             return response()->json([ 'error' => 'Failed to update project type', 'details' => $e->getMessage()], 500 );
        }
    }
    
    public function deleteProjectType( $id ) {
        $deleteProject = ProjectType::findOrFail( $id ); 
        $deleteProject->delete();
         return redirect()->back()->with( 'success', 'Project type deleted successfully.' );
    }
    
    public function leadSource () {
        $data[ 'sources' ] = LeadSource::orderBy( 'created_at', 'DESC' )->get();
        return view( 'admin.lead-source', $data );
    }
    public function addleadSource ( Request $request ) {
        try {
                $validator = Validator::make($request->all(), [
                    'source_name' => 'required|string|max:255',
                ]);
                
                if ( $validator->fails() ) {
                    return response()->json([ 'errors' => $validator->errors() ], 400 );
                } else {
                    LeadSource::create([
                    'source_name' => $request->source_name,
                ]);
                    return redirect()->back()->with( 'success', 'Lead source added successfully!' );
                }
            } catch ( \Exception $e ) {
             return response()->json([ 'error' => 'Failed to add lead source', 'details' => $e->getMessage()], 500 );
        }
    }
    
    public function editleadSource(Request $request, $id ) {
        try {
              $editsource = LeadSource::findOrFail( $id );
        
         if ( $request->filled( 'source_name' ) ) {
            $editsource->source_name = $request->source_name;
        }
        $editsource->save();
    
        return redirect()->back()->with( 'success', 'Lead source updated successfully.' );
            
        } catch ( \Exception $e ) {
             return response()->json([ 'error' => 'Failed to update lead source', 'details' => $e->getMessage()], 500 );
        }
    }
    
    public function deleteleadSource ( $id ) {
        $deleteSource = LeadSource::findOrFail( $id ); 
        $deleteSource->delete();
         return redirect()->back()->with( 'success', 'Lead source deleted successfully.' );
    }
  
    public function changeOrderStatus () {
        return view( 'admin.change-order-status' );
    }
    public function categoryDropdown () {
        $data[ 'categories' ] = Category::orderBy( 'created_at', 'DESC' )->get();
        return view( 'admin.category-dropdown', $data );
    }
    
    public function addCategory ( Request $request ) {
        try {
            $validator = Validator::make($request->all(), [
                'category_name' => 'required|string|max:255',
                'icon'          => 'required|string|max:255',
            ]);
                    
            if ( $validator->fails() ) {
                return response()->json([ 'errors' => $validator->errors() ], 400 );
            }
            
            Category::create([
                'category_name' => $request->category_name,
                'icon'          => $request->icon,
            ]);
    
            return redirect()->back()->with( 'success', 'Category added successfully!' );
    
        } catch ( Exception $e ) {
            return response()->json([ 'error' => 'Failed to add category', 'details' => $e->getMessage()], 500 );
        }
    }
   
    public function editCategory ( Request $request, $id ) {
        $request->validate([
            'category_name' => 'nullable|string|max:255',
            'icon'          => 'nullable|string',
        ]);
    
        $category = Category::findOrFail( $id );
    
        if ( $request->filled( 'category_name' ) ) {
            $category->category_name = $request->category_name;
        }
    
        if ( $request->has( 'icon' ) ) {
            $category->icon = $request->icon;
        }
    
        $category->save();
    
        return redirect()->back()->with( 'success', 'Category updated successfully!' );
    }

    public function deleteCategory ( $id ) {
        $category = Category::findOrFail( $id );
    
        $category->delete();
    
        return redirect()->back()->with( 'success', 'Category deleted successfully.' );
    }
    
    public function subCategoryDropdown()
    {
        $data['categories'] = Category::all(); 
        $data['questionnaires'] = Questionnaire::all(); 
        $data['subCategories'] = SubCategory::with('category','questionnaire')->orderBy( 'created_at', 'DESC' )->get();
        
        return view( 'admin.sub-category-dropdown', $data );
    }
    
    public function addSubCategory(Request $request)
    {
          try {
            $validator = Validator::make($request->all(), [
                'category_id'       => 'required|exists:categories,id', 
                'questionnaire_id'       => 'required|exists:questionnaires,id', 
                'sub_category_name' => 'required|string|max:255',
            ]);
                    
            if ( $validator->fails() ) {
                return response()->json([ 'errors' => $validator->errors() ], 400 );
            }
            
            SubCategory::create([
                'questionnaire_id'  => $request->questionnaire_id,
                'category_id'       => $request->category_id,
                'sub_category_name' => $request->sub_category_name,
            ]);
    
            return redirect()->back()->with( 'success', 'Sub category added successfully!' );
    
        } catch ( Exception $e ) {
            return response()->json([ 'error' => 'Failed to add sub category', 'details' => $e->getMessage()], 500 );
        }
    }
    
    public function editSubCategory(Request $request, $id) {
        try {
            $validator = Validator::make($request->all(), [
                'sub_category_name' => 'nullable|string|max:255',
                'questionnaire_id'       => 'sometimes|exists:questionnaires,id', 
                'category_id'       => 'sometimes|exists:categories,id',
            ]);
    
            if ( $validator->fails() ) {
                return response()->json([ 'errors' => $validator->errors() ], 400 );
            }
    
            $editSubCategory = SubCategory::findOrFail( $id );
    
            if ( $request->filled( 'sub_category_name' ) ) {
                $editSubCategory->sub_category_name = $request->sub_category_name;
            }
    
            if ( $request->filled( 'category_id' ) ) {
                $editSubCategory->category_id = $request->category_id;
            }
            
            
            if( $request->filled( 'questionnaire_id' ) ) {
                $editSubCategory->questionnaire_id = $request->questionnaire_id;
            }
    
            $editSubCategory->save();
    
            return redirect()->back()->with( 'success', 'Sub category updated successfully.' );
        } catch ( \Exception $e ) {
            return response()->json([ 'error' => 'Failed to update Sub category', 'details' => $e->getMessage() ], 500);
        }
    }
    
    public function deleteSubCategory($id) 
    {
        
        $deleteSubCategory = SubCategory::findOrFail( $id );
    
        $deleteSubCategory->delete();
    
        return redirect()->back()->with( 'success', 'Sub category deleted successfully.' );
        
    }
    
    public function duration () {
        $data[ 'durations' ] = Duration::orderBy( 'created_at', 'DESC' )->get();
        return view( 'admin.duration', $data );
    }
    
    public function addDuration ( Request $request ) {
        try {
            $validator = Validator::make($request->all(), [
                'duration' => 'required|string|max:255',
            ]);
                    
            if ( $validator->fails() ) {
                return response()->json([ 'errors' => $validator->errors() ], 400 );
            }
            
            Duration::create([
                'duration' => $request->duration,
            ]);
    
            return redirect()->back()->with( 'success', 'Duration added successfully!' );
    
        } catch ( Exception $e ) {
            return response()->json([ 'error' => 'Failed to add duration', 'details' => $e->getMessage()], 500 );
        }
    }
    
    public function editDuration ( Request $request, $id ) {
        $request->validate([
            'duration' => 'nullable|string|max:255',
        ]);
    
        $editDuration = Duration::findOrFail( $id );
    
        if ( $request->filled( 'duration' ) ) {
            $editDuration->duration = $request->duration;
        }
    
        $editDuration->save();
    
        return redirect()->back()->with( 'success', 'Duration updated successfully!' );
    }

    public function deleteDuration ( $id ) {
        $deleteDuration = Duration::findOrFail( $id );
    
        $deleteDuration->delete();
    
        return redirect()->back()->with( 'success', 'Duration deleted successfully.' );
    }
   
 
    public function todoType () {
        $data[ 'todotypes' ] = TodoType::orderBy( 'created_at', 'DESC' )->get();
        return view( 'admin.todo-type', $data );
    }
    
    public function addTodoType ( Request $request ) {
        try {
            $validator = Validator::make($request->all(), [
                'todo_type' => 'required|string|max:255',
            ]);
                    
            if ( $validator->fails() ) {
                return response()->json([ 'errors' => $validator->errors() ], 400 );
            }
            
            TodoType::create([
                'todo_type' => $request->todo_type,
            ]);
    
            return redirect()->back()->with( 'success', 'Todo type added successfully!' );
    
        } catch ( Exception $e ) {
            return response()->json([ 'error' => 'Failed to add todo type', 'details' => $e->getMessage()], 500 );
        }
    }
    
    public function editTodoType ( Request $request, $id ) {
        $request->validate([
            'todo_type' => 'nullable|string|max:255',
        ]);
    
        $editType = TodoType::findOrFail( $id );
    
        if ( $request->filled( 'todo_type' ) ) {
            $editType->todo_type = $request->todo_type;
        }
    
        $editType->save();
    
        return redirect()->back()->with( 'success', 'Todo type updated successfully!' );
    }

    public function deleteTodoType ( $id ) {
        $deleteType = TodoType::findOrFail( $id );
    
        $deleteType->delete();
    
        return redirect()->back()->with( 'success', 'Todo type deleted successfully.' );
    }
    public function financeCompany () {
        $data[ 'finances' ] = FinanceCompany::with( 'tenures' )->orderBy( 'created_at', 'DESC' )->get();
        return view( 'admin.finance-company', $data );
    }
    
    public function addFinanceCompany ( Request $request ) {
        try {
             $validator = Validator::make($request->all(), [
                'company_name' => 'required|string|max:255',
                'status'       => 'nullable|in:active,inactive',
            ]);
                 FinanceCompany::create([
                'company_name' => $request->company_name,
                'status'       => $request->status ?? 'active',
            ]);
    
            return redirect()->back()->with( 'success', 'Finance company added successfully!' );
           
            
        } catch ( Exception $e ) {
            return response()->json([ 'error' => 'Failed to add finance company', 'details' => $e->getMessage()], 500 );
        }
    }
    
    public function editFinanceCompany( Request $request, $id ) {
        try {
            $request->validate([
            'company_name' => 'nullable|string|max:255',
            'status'       => 'nullable|in:active,inactive',
        ]);
    
        $editFinance = FinanceCompany::findOrFail( $id );
    
        if ( $request->filled( 'company_name' ) ) {
            $editFinance->company_name = $request->company_name;
        }
        if ( $request->filled( 'status' ) ) {
            $editFinance->status = $request->status;
        }
    
        $editFinance->save();
    
        return redirect()->back()->with( 'success', 'Finance company updated successfully!' );
            
        } catch ( Exception $e ) {
            return response()->json([ 'error' => 'Failed to edit finance company', 'details' => $e->getMessage()], 500 );
        }
    }
    
    public function deleteFinanceCompany ( $id ) {
         $deleteFinance = FinanceCompany::findOrFail( $id );
        $deleteFinance->delete();
        
        return redirect()->back()->with( 'success', 'Finance company deleted successfully!' );
    }
    
    public function addFinanceTenure ( Request $request ) {
        try {
            $validator = Validator::make($request->all(), [
                'finance_id'    => 'required|exists:finance_companies,id',
                'tenure_period' => 'required|integer|max:255',
                'tenure_fee'    => 'required',
            ]);
                 CompanyTenure::create([
                'finance_id'    => $request->finance_id,
                'tenure_period' => $request->tenure_period,
                'tenure_fee'    => $request->tenure_fee,
            ]);
    
            return redirect()->back()->with( 'success', 'Finance tenure added successfully!' );
            
        } catch ( Exception $e ) {
            return response()->json([ 'error' => 'Failed to add finance tenure', 'details' => $e->getMessage()], 500 );
        }
    }
    
    public function editFinanceTenure ( Request $request, $id ) {
        try {
            $request->validate([
                'finance_id'    => 'required|exists:finance_companies,id',
                'tenure_period' => 'nullable|integer|max:255',
                'tenure_fee'    => 'nullable',
        ]);
    
        $editTenure = CompanyTenure::findOrFail( $id );
    
        if ( $request->filled( 'tenure_period' ) ) {
            $editTenure->tenure_period = $request->tenure_period;
        }
        if ( $request->filled( 'tenure_fee' ) ) {
            $editTenure->tenure_fee = $request->tenure_fee;
        }
    
        $editTenure->save();
    
        return redirect()->back()->with( 'success', 'Finance company tenure updated successfully!' );
            
        } catch ( Exception $e ) {
            return response()->json([ 'error' => 'Failed to edit finance company tenure', 'details' => $e->getMessage()], 500 );
        }
    }
    
    public function deleteFinanceTenure($id) {
        $deleteTenure = CompanyTenure::findOrFail( $id );
        $deleteTenure->delete();
        
        return redirect()->back()->with( 'success', 'Finance company tenure deleted successfully!' );
    }
    
    public function department () {
        $data[ 'departments' ] = Department::orderBy( 'created_at', 'DESC' )->get();
        return view( 'admin.department', $data );
    }
    public function addDepartment ( Request $request ) {
        try {
            $validator = Validator::make($request->all(), [
                'department_name' => 'required|string|max:255',
            ]);
                    
            if ( $validator->fails() ) {
                return response()->json([ 'errors' => $validator->errors() ], 400 );
            }
            
            Department::create([
                'department_name' => $request->department_name,
            ]);
    
            return redirect()->back()->with( 'success', 'Department added successfully!' );
    
        } catch ( Exception $e ) {
            return response()->json([ 'error' => 'Failed to add department', 'details' => $e->getMessage()], 500 );
        }
    }
    public function editDepartment(Request $request, $id ) {
        try {
            $request->validate([
                'department_name' => 'nullable|string|max:255',
            ]);
            
            $editDepartment = Department::findOrFail( $id );
            
            if ( $request->filled( 'department_name' ) ) {
                $editDepartment->department_name = $request->department_name;
            }
            $editDepartment->save();
    
        return redirect()->back()->with( 'success', 'Department updated successfully!' );
            
        } catch ( Exception $e ) {
            return response()->json([ 'error' => 'Failed to edit department', 'details' => $e->getMessage()], 500 );
        }
        
    }
    public function deleteDepartment ( $id ) {
        $deleteDepartment = Department::findOrFail( $id );
        $deleteDepartment->delete();
        
        return redirect()->back()->with( 'success', 'Department deleted successfully!' );
        
    }
    public function estimateTemplate () {
        return view( 'admin.estimate-template' );
    }
    
    public function editProfile () { 
        return view( 'admin.edit-profile' );
    }
    public function updateProfile ( Request $request ) {
        $admin = Auth::guard( 'admin' )->user();
    
        if ( $request->hasFile( 'photo' ) ) {
            $photoPath = public_path( 'images/admin' );
    
            // Create directory if it doesn't exist
            if ( !is_dir( $photoPath ) ) {
                mkdir( $photoPath, 0755, true );
            }
    
            // Delete existing photo if present
            if ( !empty( $admin->photo ) ) {
                $existingPhotoPath = $photoPath . '/' . $admin->photo;
                if ( file_exists( $existingPhotoPath ) ) {
                    unlink( $existingPhotoPath );
                }
            }
    
            $fileName = $request->file( 'photo' )->getClientOriginalName();
            $request->file( 'photo' )->move($photoPath, $fileName);
    
            $admin->photo = $fileName;
        }
        
        $admin->firstName = $request->firstName;
        $admin->lastName  = $request->lastName;
        $admin->save();
    
        return redirect()->route( 'edit.profile' )->with( 'success', 'Profile updated successfully' );
    }

}
