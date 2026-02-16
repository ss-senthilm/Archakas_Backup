<?php
   
namespace App\Http\Controllers\API;
   
use Illuminate\Http\Request;
use App\Http\Controllers\API\BaseController as BaseController;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Validator;
use Illuminate\Http\JsonResponse;
use Laravel\Sanctum\HasApiTokens;
   
class RegisterController extends BaseController
{
    /**
     * Register api
     *
     * @return \Illuminate\Http\Response
     */
    public function register(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|email',
            'password' => 'required',
            'c_password' => 'required|same:password',
        ]);
   
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());       
        }
   
        $input = $request->all();
        $input['password'] = bcrypt($input['password']);
        $user = User::create($input);
        $success['token'] =  $user->createToken('MyApp')->plainTextToken;
        $success['name'] =  $user->name;
   
        // return $this->sendResponse($success, 'User register successfully.');

        return response()->json(['token' => $success['token'], 'user' => $user], 201);
    }
   
    /**
     * Login api
     *
     * @return \Illuminate\Http\Response
     */
    public function login(Request $request): JsonResponse
    {
        if(Auth::attempt(['email' => $request->email, 'password' => $request->password])){ 
            $user = Auth::user(); 
            $success['token'] =  $user->createToken('Deepam Vision')->plainTextToken; 
            $success['name'] =  $user->name;
   
            // return $this->sendResponse($success, 'User login successfully.');
            return response()->json(['token' => $success['token'], 'user' => $user], 200); 
        } 
        else{ 
            // return $this->sendError('Unauthorised.', ['error'=>'Unauthorised']);
            return response()->json(['error' => 'Unauthorized'], 401);
        } 
    }

    public function logout(Request $request): JsonResponse
    {
        auth('sanctum')->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Successfully logged out']);  
    } 
}
