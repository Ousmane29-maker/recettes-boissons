
<section class="search-box">

  <div class="search-form">

    <div class="search-row">
      <label>Inclure ces aliments</label>
      <input id="include-input" type="text">
      <div class="chips" id="include-chips"></div>
      <div class="suggest-list d-none" id="include-suggest"></div>
    </div>

    <div class="search-row">
      <label>Exclure ces aliments</label>
      <input id="exclude-input" type="text">
      <div class="chips" id="exclude-chips"></div>
      <div class="suggest-list d-none" id="exclude-suggest"></div>
    </div>

    
    <div class="search-actions">
      <button id="run-search" class="btn btn-primary">
        Lancer la recherche
      </button>
      <button id="clear-search" class="btn btn-secondary">
        Réinitialiser
      </button>
    </div>

  </div>

  <section class="results-section">
    <div class="results-header">
      <h2>Résultats</h2>
      <p class="results-subtitle" id="result-count">
        Aucun résultat pour l'instant.
      </p>
    </div>

    <div class="recipes-grid" id="results-grid"></div>
  </section>

</section>

  <div class="recipe-detail-container"></div>
</div>

<script>
  window.BASE_URL = "<?= BASE_URL ?>";
</script>


<script src="<?= BASE_URL ?>js/search.js"></script>

