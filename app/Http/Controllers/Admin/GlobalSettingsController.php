<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use App\Models\EstimateStatus;
use App\Models\CustomerStatus;
use App\Models\Questionnaire;
use App\Models\Question;
use App\Models\Option;
use App\Models\ChangeOrder;
use App\Models\TodoStatus;
use App\Models\Unit;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\Item;
use App\Models\Assembly;
use Illuminate\Support\Facades\Storage;

class GlobalSettingsController extends Controller
{
    public function estimateStatus () {
         $data[ 'estimateStatuses' ] = EstimateStatus::orderBy( 'created_at', 'DESC' )->get();
        return view( 'admin.estimate-status' ,$data);
    }
    
    public function estimateStatusSave(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                 'estimate_status' => 'required|string|max:255',
                 'estimate_value' => 'required|string|max:255',
                 'estimate_color' => 'required|string|max:7', // hex color
                 'is_default' => 'nullable',
            ]);
                    
            if( $validator->fails() ){
                return response()->json([ 'errors' => $validator->errors() ], 400 );
            } else {
                $data = $request->all();
                 EstimateStatus::create($data);
        
            return redirect()->back()->with( 'success', 'Customer status added successfully!' );
            }
        } catch ( \Exception $e ) {
             return response()->json([ 'error' => 'Failed to add Customer status', 'details' => $e->getMessage()], 500 );
        }
    }
    
    public function deleteEstimateStatus($id){
        $deleteEstimateStatus = EstimateStatus::findOrFail($id);
    
        $deleteEstimateStatus->delete();
    
        return redirect()->back()->with( 'success', 'Estimate Status deleted successfully.' );
    }
    
    public function updateEstimateStatus(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'id' => 'required|integer|exists:customer_statuses,id',
                'estimate_status' => 'required|string|max:255',
                'estimate_value' => 'required|string|max:255',
                'estimate_color' => 'nullable',
                'is_default' => 'nullable',
            ]);
    
            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 400);
            }
    
            // Prepare data
            $data = $request->only(['estimate_status', 'estimate_value', 'estimate_color']);
            $data['is_default'] = $request->has('is_default') ? 1 : 0;
    
            EstimateStatus::where('id', $request->id)->update($data);
    
            return redirect()->back()->with('success', 'Customer status updated successfully!');
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to update Customer status',
                'details' => $e->getMessage()
            ], 500);
        }
    }
    
    public function customerStatus(){
        
        $data['customerStatuses'] = CustomerStatus::orderBy( 'created_at', 'DESC' )->get();
        
        return view( 'admin.customer-status' ,$data);
    }
    
    public function customerStatusSave( Request $request ) {
        try {
            $validator = Validator::make($request->all(), [
                 'status' => 'required|string|max:255',
                 'value' => 'required|string|max:255',
                 'color' => 'required|string|max:7', // hex color
                 'is_default' => 'nullable',
            ]);
                    
            if( $validator->fails() ){
                return response()->json([ 'errors' => $validator->errors() ], 400 );
            } else {
                $data = $request->all();
                 CustomerStatus::create($data);
        
            return redirect()->back()->with( 'success', 'Customer status added successfully!' );
            }
        } catch ( \Exception $e ) {
             return response()->json([ 'error' => 'Failed to add Customer status', 'details' => $e->getMessage()], 500 );
        }
    }
    
    public function deleteCustomerStatus($id){
        $deleteCustomerStatus = CustomerStatus::findOrFail($id);
    
        $deleteCustomerStatus->delete();
    
        return redirect()->back()->with( 'success', 'Customer Status deleted successfully.' );
    }
    
    public function updateCustomerStatus(Request $request)
    {
        try{
            $validator = Validator::make($request->all(), [
                'id' => 'required|integer|exists:customer_statuses,id',
                'status' => 'required|string|max:255',
                'value' => 'required|string|max:255',
                'color' => 'required|string|max:255',
                'is_default' => 'nullable',
            ]);
    
            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 400);
            }
    
            // Prepare data
            $data = $request->only(['status', 'value', 'color']);
            $data['is_default'] = $request->has('is_default') ? 1 : 0;
    
            CustomerStatus::where('id', $request->id)->update($data);
    
            return redirect()->back()->with('success', 'Customer status updated successfully!');
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to update Customer status',
                'details' => $e->getMessage()
            ], 500);
        }
    }
    
    public function questionnaire() {
         $data['questionnaires'] = Questionnaire::orderBy( 'created_at', 'DESC' )->get();
         $data['questions'] = Question::with('options')->get();
         
        return view( 'admin.questionnaire' ,$data);
    }
    
    
    public function addQuestionnaire(Request $request) {
        try{
            $validator = Validator::make($request->all(), [
                'questionnaire_name' => 'required|string|max:255',
            ]);
                    
            if( $validator->fails() ){
                return response()->json([ 'errors' => $validator->errors() ], 400 );
            } else {
                 Questionnaire::create([
                'questionnaire_name' => $request->questionnaire_name,
            ]);
        
            return redirect()->back()->with( 'success', 'Questionnaire added successfully!' );
            }
        }catch( \Exception $e ){
             return response()->json([ 'error' => 'Failed to add questionnaire', 'details' => $e->getMessage()], 500 );
        }
    }
    
    public function deleteQuestionnaire($id){
        $deleteQuestion = Questionnaire::findOrFail($id);
    
        $deleteQuestion->delete();
    
        return redirect()->back()->with( 'success', 'Questionnaire deleted successfully.' );
    }
    
    
    public function updateQuestionnaire(Request $request, $id)
    {
        try {
            $validator = Validator::make($request->all(), [
                'questionnaire_name' => 'required|string|max:255',
            ]);
    
            if ($validator->fails()) {
                return response()->json([
                    'errors' => $validator->errors()
                ], 400);
            }
    
            $questionnaire = Questionnaire::findOrFail($id);
            $questionnaire->update([
                'questionnaire_name' => $request->questionnaire_name,
            ]);
    
            return response()->json([
                'success' => true,
                'message' => 'Questionnaire updated successfully!',
                'data' => $questionnaire
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to update questionnaire',
                'details' => $e->getMessage()
            ], 500);
        }
    }
    
    public function saveQuestion(Request $request)
    {
        $data = $request->validate([
            'questionnaire_id' => 'required',
            'questions' => 'required|array',
        ]);

        foreach ($data['questions'] as $q) {
            $question = Question::create([
                'text' => $q['question'],
                'type' => $q['type'],
                'questionnaire_id' => $data['questionnaire_id'],
                'required' => $q['required'] ?? false,
            ]);

            if ($q['type'] === 'dropdown' && !empty($q['options'])) {
                foreach ($q['options'] as $opt) {
                    Option::create([
                        'question_id' => $question->id,
                        'value' => $opt,
                    ]);
                }
            }
        }

        return response()->json(['status' => 'success']);
    }
    
    
    public function changeOrderStatus()
    {
        
        $data[ 'changeOrders' ] = ChangeOrder::orderBy( 'created_at', 'DESC' )->get();
        
        return view( 'admin.change-order-status',$data );
    }
    
    
    public function changeOrderStatusSave(Request $request) 
    {
        try {
            $validator = Validator::make($request->all(), [
                 'change_order_status' => 'required|string|max:255',
                 'change_order_value' => 'required|string|max:255',
                 'change_order_color' => 'required|string|max:7', // hex color
                 'is_default' => 'nullable',
            ]);
                    
            if( $validator->fails() ){
                return response()->json([ 'errors' => $validator->errors() ], 400 );
            } else {
                $data = $request->all();
                 ChangeOrder::create($data);
        
            return redirect()->back()->with( 'success', 'Change Order status added successfully!' );
            }
        } catch ( \Exception $e ) {
             return response()->json([ 'error' => 'Failed to add Change Order status', 'details' => $e->getMessage()], 500 );
        }
    }
    
    public function deleteChangeOrderStatus($id)
    {
        $deleteChangeOrder = ChangeOrder::findOrFail($id);
        $deleteChangeOrder->delete();
        
        return redirect()->back()->with( 'success', 'Change Order Status deleted successfully.' );
    }
    
    public function updateChangeOrderStatus(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                 'change_order_status' => 'required|string|max:255',
                 'change_order_value' => 'required|string|max:255',
                 'change_order_color' => 'required|string|max:7', // hex color
                 'is_default' => 'nullable',
            ]);
                    
             if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 400);
            }
            // Prepare data
            $data = $request->only(['change_order_status', 'change_order_value', 'change_order_color']);
            $data['is_default'] = $request->has('is_default') ? 1 : 0;
    
            ChangeOrder::where('id', $request->id)->update($data);
    
            return redirect()->back()->with('success', 'Change Order status updated successfully!');
            
        } catch ( \Exception $e ) {
             return response()->json([ 'error' => 'Failed to Update Change Order status', 'details' => $e->getMessage()], 500 );
        }
    }
    
    public function getQuestions($id)
    {
        // dd("sfdsf");
        $questions = Question::with('options')
            ->where('questionnaire_id', $id)
            ->get();
    
        return response()->json($questions);
    }
    
    public function deleteQuestion($id)
    {
        try {
            $question = Question::with('options')->findOrFail($id);
    
            // Delete all related options first
            $question->options()->delete();
    
            // Delete the question itself
            $question->delete();
    
            return response()->json([
                'success' => true,
                'message' => 'Question and its options deleted successfully.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete question.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    public function todoStatus() 
    {
        $data[ 'todoStatuses' ] = TodoStatus::orderBy( 'created_at', 'DESC' )->get();
        
        // dd($data);
        
        return view( 'admin.todo-status',$data);
    }
    
    
    public function todoStatusSave(Request $request) 
    {
        try {
            $validator = Validator::make($request->all(), [
                 'status' => 'required|string|max:255',
                 'value' => 'required|string|max:255',
                 'color' => 'required|string|max:7', // hex color
                 'is_default' => 'nullable',
            ]);
                    
            if( $validator->fails() ){
                return response()->json([ 'errors' => $validator->errors() ], 400 );
            } else {
                $data = $request->all();
                   // If is_default is set, reset all others to false
                if (!empty($data['is_default']) && $data['is_default']) {
                    TodoStatus::where('is_default', true)->update(['is_default' => false]);
                } else {
                    $data['is_default'] = false; // fallback
                }
            
                 TodoStatus::create($data);
        
            return redirect()->back()->with( 'success', 'Todo status added successfully!' );
            }
        } catch ( \Exception $e ) {
             return response()->json([ 'error' => 'Failed to add Todo status', 'details' => $e->getMessage()], 500 );
        }
    }
    
    public function deleteTodoStatus($id)
    {
        try {
            $todoStatus = TodoStatus::findOrFail($id);
    
            // If the record being deleted is default
            if ($todoStatus->is_default) {
                // Find another record to move default to
                $anotherStatus = TodoStatus::where('id', '!=', $todoStatus->id)->first();
    
                if ($anotherStatus) {
                    $anotherStatus->update(['is_default' => true]);
                } else {
                    return redirect()->back()->with('error', 'You cannot delete the only default status.');
                }
            }
    
            $todoStatus->delete();
    
            return redirect()->back()->with('success', 'Todo Status deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to delete Todo Status. ' . $e->getMessage());
        }
    }
    

    public function updateTodoStatus(Request $request, $id)
    {
        try {
            $validator = Validator::make($request->all(), [
                'status' => 'required|string|max:255',
                'value'  => 'required|string|max:255',
                'color'  => 'required|string|max:7',
                'is_default' => 'nullable',
            ]);
    
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
    
            $todoStatus = TodoStatus::findOrFail($id);
    
            $data = $request->all();
            $data['is_default'] = $request->has('is_default') ? 1 : 0;
            if ($data['is_default']) {
                // If making this one default → reset all others
                TodoStatus::where('id', '!=', $todoStatus->id)->update(['is_default' => 0]);
            } else {
                
                // If unchecking default but this was previously default → reassign
                if ($todoStatus->is_default) {
                    $another = TodoStatus::where('id', '!=', $todoStatus->id)->first();
                    if ($another) {
                        $another->update(['is_default' => 1]);
                    } else {
                        return redirect()->back()->with('error', 'At least one status must remain default.');
                    }
                }
            }
    
            $todoStatus->update($data);
    
            return redirect()->back()->with('success', 'Todo Status updated successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to update Todo Status. ' . $e->getMessage());
        }
    }
    
    public function globalSettings() 
    {
        $data['units']= Unit::all();
        $data['categories']= Category::with('subcategories')->get();
        $data['sub_categories']= SubCategory::all();
        
        $data['items']= Item::with(['category','subCategory','unit'])->orderBy('created_at','desc')->get();
        // dd($data);
        
        return view( 'admin.global-settings', $data);
    }
    
    public function getSubcategories($categoryId)
    {
        $subcategories = SubCategory::where('category_id', $categoryId)->get();
    
        return response()->json($subcategories);
    }
    
    
    public function addItem(Request $request)
    {
        $validated = $request->validate([
            'name'               => 'required|string|max:255',
            'category_id'        => 'required|exists:categories,id',
            'sub_category_id'    => 'nullable|exists:sub_categories,id',
            'unit_id'            => 'nullable|exists:units,id',
            'unit_price'         => 'required',
            'type'               => 'required|in:labor,material,permit',
            'picture'            => 'nullable|image|mimes:jpg,jpeg,png|max:2048', // 2MB limit
            'vendor_link'        => 'nullable|url',
            'description'        => 'nullable|string',
            'is_unit_applicable' => 'boolean',
            'add_margin'         => 'boolean',
            'active'             => 'boolean',
        ]);

        // Handle file upload
        if ($request->hasFile('picture')) {
            $file = $request->file('picture');
            $filename = time().'_'.$file->getClientOriginalName();
            $path = $file->storeAs('items', $filename, 'public'); // stored in storage/app/public/items
            $validated['picture'] = $path;
        }

        Item::create($validated);

        return redirect()->back()->with('success', 'Item created successfully!');
    }
    
    
        
    public function deleteItem($id){
        $deleteItem = Item::findOrFail($id);
    
        $deleteItem->delete();
    
        return redirect()->back()->with( 'success', 'Item deleted successfully.' );
    }
    
    
    public function editItem($id)
    {
        $item = Item::with(['category','subCategory'])->findOrFail($id);
    
        // Return JSON (for AJAX)
        return response()->json($item);
    }
    
    public function updateItem(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'nullable|string|max:255',
            'sub_category_id' => 'nullable|string|max:255',
            'unit_id' => 'nullable|string|max:255',
            'unit_price' => 'required',
            'type' => 'nullable|string|max:255',
            'picture' => 'nullable|image|mimes:jpg,jpeg,png|max:2048', // 2MB limit
            'vendor_link' => 'nullable|string',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);
    
        $item = Item::findOrFail($id);
    
        // Handle file upload
        if ($request->hasFile('picture')) {
            // Delete old picture if exists
            if ($item->picture && Storage::disk('public')->exists($item->picture)) {
                Storage::disk('public')->delete($item->picture);
            }
    
            // Store new picture
            $file = $request->file('picture');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('items', $filename, 'public'); // storage/app/public/items
            $validated['picture'] = $path;
        }
    
        $item->update($validated);
    
        return redirect()->back()->with('success', 'Item updated successfully!');
    }
    
    public function storeAssembly(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255']);
        
        $assembly = Assembly::create(['name' => $request->name]);
        return response()->json(['id' => $assembly->id, 'name' => $assembly->name]);
    }
    
    public function assembly()
    {
        
        $data['assemblies'] = Assembly::all();
        
        return view( 'admin.assembly',$data);
    }
    
   public function getAssemblyItems(Assembly $assembly)
    {
        $items = $assembly->items()
            ->with(['category', 'subCategory', 'unit'])
            ->get()
            ->makeHidden('pivot');
    
        return response()->json($items);
    }

    
    public function deleteAssembly($assemblyId)
    {
        $assembly = Assembly::findOrFail($assemblyId);
        
        $assembly->delete();
        
        return redirect()->back()->with('success', 'Assembly deleted Successfully.');
        
    }
    
    public function getAllItems()
    {
        $items = Item::with('category', 'subCategory', 'unit')->get();
    
        return response()->json($items);
    }
    
    
    public function updateAssembly(Request $request, $id)
    {
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
            ]);
    
            if ($validator->fails()) {
                return response()->json([
                    'errors' => $validator->errors()
                ], 400);
            }
    
            $assembly = Assembly::findOrFail($id);
            $assembly->update([
                'name' => $request->name,
            ]);
    
            return response()->json([
                'success' => true,
                'message' => 'Assembly updated successfully!',
                'data' => $assembly
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to update assembly',
                'details' => $e->getMessage()
            ], 500);
        }
    }
    
    public function addItems(Request $request, $assemblyId)
    {
        $assembly = Assembly::findOrFail($assemblyId);
    
        // Validate the request
        $validated = $request->validate([
            'items'   => 'required|array',
            'items.*' => 'exists:items,id',
        ]);
    
        // Attach items without removing existing ones
        $assembly->items()->syncWithoutDetaching($validated['items']);
    
        return response()->json([
            'status'  => 'success',
            'message' => 'Items added successfully to the assembly.',
        ]);
    }
    
    public function removeItem(Assembly $assembly, Item $item)
    {
        $assembly->items()->detach($item->id);
    
        return response()->json(['success' => true, 'message' => 'Item removed from assembly']);
    }
    
 



    
}
