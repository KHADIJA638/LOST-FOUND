use App\Http\Controllers\ObjectItemController;
use Illuminate\Support\Facades\Route;

// Auth routes (Breeze)
Route::middleware('auth:sanctum')->group(function() {
    Route::get('/user', function() { return auth()->user(); });
    Route::post('/logout', [\App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'destroy']);
    
    // ObjectItems
    Route::apiResource('objects', ObjectItemController::class);
});
