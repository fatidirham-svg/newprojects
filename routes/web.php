 <?php
 /*
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

//ex1
Route::get('/', function () {
    return view('welcome');
});
Route::get('/login',function(){
    return "login page";
})->name="login";

Route::get('/page{id}',function($id){
    return"page n $id";
});



Route::get('contact', function() {
return "C'est moi le contact.";
});

Route::get('/test/{param}',function($param){
    return "le param $param";
});
//c
Route::get('/test-vue/{param}',function($param){
    return view('wlecome',["param"=>$param]);
});
//D
Route::view('/hello', 'welcome', ['param' => 'Bonjour']);

//4
Route::get('/Formation/{formation}/filiere/{filiere}/groupe/{groupe}/stagiaire/{stagiaire?}', function($formation, $filiere, $groupe, $stagiaire = null) {
    if (!$stagiaire) {
        $stagiaire = date('Y'); // Année en cours
    }
    return "Formation: $formation, Filière: $filiere, Groupe: $groupe, Stagiaire: $stagiaire";
});


Route::get('/Formation/{formation}/filiere/{filiere}/groupe/{groupe}/stagiaire/{stagiaire?}', function($formation, $filiere, $groupe, $stagiaire = null) {
    if (!$stagiaire) {
        $stagiaire = date('Y');
    }
    return view('welcome', compact('formation','filiere','groupe','stagiaire'));
});


//ex2

// 1. /bienvenue
Route::get('/bienvenue', function() {
    return "Bienvenue sur mon site Laravel !";
});

// 2. /user/{nom}
Route::get('/user/{nom}', function($nom) {
    return "Bonjour $nom !";
});

// 3. /produit/{id} avec contrainte nombre
Route::get('/produit/{id}', function($id) {
    return "Détails du produit numéro $id";
})->where('id', '[0-9]+');

// 4. /message/{destinataire?}
Route::get('/message/{destinataire?}', function($destinataire = null) {
    return $destinataire ? "Message pour $destinataire" : "Message général";
});

//ex3

Route::get('/calculer/addition/{a}/{b}',function($a,$b){
    return "$a + $b =" . ($a + $b);
})->where(['a'=>'[0-9]','b'=>'[0-9]']);

//2
Route::get('/calculer/soustraction/{a}/{b}',function($a,$b){
    return "$a - $b =" . ($a - $b);
})->where(['a'=>'[0-9]','b'=>'[0-9]']);

//3
Route::get('/calculer/multiplication/{a}/{b}',function($a,$b){
    return "$a x $b =" . ($a * $b);
})->where(['a'=>'[0-9]','b'=>'[0-9]']);

//4
Route::get('/calculer/division/{a}/{b}',function($a,$b){
    return "$a / $b =" . ($a / $b);
})->where(['a'=>'[0-9]','b'=>'[0-9]']);
Route::get('/calculatrice',function(Request $Request){
    $a=$Request->input('a');
    $b=$Request->input('b');
    $op=$Request->input('op');

    $res="";


switch($op){
        case '+';
        $res=$a+$b;
        break ;
    
     case '-';
        $res=$a-$b;
        break ;
   case '*';
        $res=$a*$b;
        break ;
     case '/';
        $res=($b != 0 )? $a /$b :' Erreur division par zero' ;
        break ;
    };

return redirect() ->route('calculer', ['result' => $res]);
});
Route::get ('/about',function(){
    return view("about");
});
Route::get('/products',function(){
    return view('products');
});
*/
Route::view('/home', 'home');
Route::view('/about', 'about');
Route::view('/contact', 'contact');
Route::view('/products','Products');

use App\Http\Controllers\ProductController;

Route::get('/products', [ProductController::class, 'index'])
    ->name('products.index');

Route::get('/products/{id}', [ProductController::class, 'show'])
    ->name('products.show');

Route::get('/products', [ProductController::class, 'index']);