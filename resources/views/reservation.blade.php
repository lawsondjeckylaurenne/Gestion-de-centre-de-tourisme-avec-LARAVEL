 @extends('navbar.model')
 @section('content')
     <style>
         h2 {
             margin-top: 10rem;
         }
     </style>
     <h2>Formulaire de reservation de vol</h2>
     <div class="container">

         <form action="/submit" method="post">
             @csrf
             <div class="form-row">
                 <div class="form-group col-md-6">
                     <label for="nom">Nom</label>
                     <input type="text" class="form-control" id="nom" name="nom" required>
                 </div>
                 <div class="form-group col-md-6">
                     <label for="email">Email</label>
                     <input type="email" class="form-control" id="email" name="email" required>
                 </div>
             </div>
             <div class="form-row">
                 <div class="form-group col-md-6">
                     <label for="depart">Ville de départ</label>
                     <select id="depart" name="depart" class="form-control" required>
                         <option selected>Choisir...</option>
                         <option>Lome</option>
                         <option>Accra</option>
                         <option>Dakar</option>
                     </select>
                 </div>
                 <div class="form-group col-md-6">
                     <label for="destination">Destination </label>
                     <select id="destination" name="destination" class="form-control" required>
                         <option selected>Choisir...</option>
                         <option>Paris</option>
                         <option>Bruxelles</option>
                         <option>Pekin</option>
                     </select>
                 </div>
             </div>
             <div class="form-row">
                 
                 <div class="form-group col-md-6">
                     <label for="telephone">Numéro de téléphone</label>
                     <input type="tel" class="form-control" id="telephone" name="telephone" required>
                 </div>
                 
                 <div class="form-group col-md-6">
                     <label for="options">Options</label>
                     <select id="options" name="options" class="form-control" required>
                         <option selected>Choisir...</option>
                         <option>Aller simple</option>
                         <option>Retour</option>
                         <option>Aller-retour</option>
                     </select>
                 </div>
                 <div class="form-group col-md-6">
                    <label for="prix">Prix</label>
                    <input type="number" class="form-control" id="prix" name="prix" required>
                </div>
             </div>
             <button type="submit" class="btn btn-primary">Réserver</button>
         </form>
     </div>
    
     <script src="{{asset('js/prix.js')}}"></script>


   
 @endsection
