<form action="./controller/PersonneController.php" method="post">
    <label for="nom">Nom:</label>
    <input type="text" id="nom" name="nom" required>
    <br>
    <label for="prenom">prenom:</label>
    <input type="text" id="prenom" name="prenom" required>
    <br>
    <label for="age">Age:</label>
    <input type="number" id="age" name="age" step="0.01" required>
    <br>
    <!-- <label for="quantite">Quantité:</label>
    <input type="number" id="quantite" name="quantite" required>
    <br> -->
    <label for="matiere1">Matiere 1:</label>
    <select name="matiere1" id="matiere1" required>
        <option value="">Sélectionnez une matiere</option>
        <option value="Algebre">Algebre</option>
        <option value="Algo">Algo</option>
        <option value="Base de donne">Base de donne</option>
    </select>
    <br>
    <label for="volumeHorMat2">Volume Horaire Matiere 2:</label>
    <input type="number" id="volumeHorMat2" name="volumeHorMat2" required>
      <label for="matiere2">Matiere 2:</label>
    <select name="matiere2" id="matiere2" required>
        <option value="">Sélectionnez une matiere</option>
        <option value="Algebre">Algebre</option>
        <option value="Algo">Algo</option>
        <option value="Base de donne">Base de donne</option>
    </select>
    <label for="volumeHorMat2">Volume Horaire Matiere 2:</label>
    <input type="number" id="volumeHorMat2" name="volumeHorMat2" required>
     <label for="tarifHoraire">tarif Horaire:</label>
    <input type="number" id="tarifHoraire" name="tarifHoraire" required>
    <input type="submit" value="Ajouter">
</form>