<?php

namespace App\Http\Controllers;

abstract class Controller
{
     public function uploadFile ( $file,$folder, $prefix = '' ) {
        try {
             $filename = $prefix . '_' . time() . rand(10,99).'.' . $file->getClientOriginalExtension();
            $file->storeAs( $folder, $filename, 'public' );
            return ['status' => 1,'filename'=>$filename];
        }
        catch ( Exception $e ) {
             $response = [
                'status' => 0,
                'message' => $e->getMessage() 
            ];
        }
    }
}
