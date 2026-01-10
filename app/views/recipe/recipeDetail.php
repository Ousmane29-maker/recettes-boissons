<?php 
$isFavorite = $isFavorite ?? false; 
?>
<button class="close-recipe-detail btn btn-secondary ">×</button>


<div class="recipe-detail-card"> 
    <div class="recipe-detail-image">
            <?php 
            $photo_path = PHOTOS_PATH . $recipe['photo'];
            $exists = file_exists($photo_path);
            ?>
            <img src="<?= $exists ? $photo_path : 'https://placehold.co/500x300?text=...' ?>" alt="Photo"> <!-- Mieux vaut utilier une image,  en production -->
        </div>
    <div>

    <div class="recipe-detail-content">
        <h2><?= $recipe['title'] ?></h2>
            
        <p><strong>Ingrédients :</strong></p>
       <ul>
        <?php 
        $ingredientsList = explode('|', $recipe['ingredients']); 
        foreach ($ingredientsList as $item): 
            $item = trim($item); 
            if (!empty($item)): ?>
                <li><?= $item ?></li>
            <?php endif; 
        endforeach; ?>
        </ul>
                
        <p><strong>Préparation :</strong></p>
        <p><?= $recipe['preparation'] ?></p>

    </div>
</div>    

</div>
<button class="add-cancel-favorite btn <?= $isFavorite ? 'is-favorite btn-danger' : 'btn-primary' ?>" 
        data-recipe-id="<?= $recipe['recipe_id'] ?>">
    <?= $isFavorite ? 'Retirer des favoris' : 'Ajouter en favoris' ?>
</button>


