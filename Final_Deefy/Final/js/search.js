document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('search-input');
    const searchResults = document.getElementById('search-results');
    const searchContainer = document.querySelector('.search-container');
    
    if (searchInput && searchResults && searchContainer) {
        let searchTimeout;
        
        searchInput.addEventListener('focus', function() {
            searchResults.style.opacity = '1';
            searchResults.style.visibility = 'visible';
            searchResults.style.transform = 'translateY(0)';
        });
        
        searchInput.addEventListener('input', function(e) {
            const query = e.target.value.trim();
            
            clearTimeout(searchTimeout);
            
            if (query.length < 2) {
                searchResults.innerHTML = '<div class="search-result-item">Tapez au moins 2 caractères...</div>';
                return;
            }
            
            searchTimeout = setTimeout(() => {
                performSearch(query);
            }, 300);
        });

        document.addEventListener('click', function(e) {
            if (!searchContainer.contains(e.target)) {
                hideSearchResults();
            }
        });
        
        async function performSearch(query) {
            try {
                searchResults.innerHTML = '<div class="search-result-item">Recherche en cours...</div>';
                
                const response = await fetch(`?action=search&q=${encodeURIComponent(query)}`);
                const results = await response.json();
                
                displaySearchResults(results);
                
            } catch (error) {
                console.log('Utilisation des données mockées');
                const mockResults = getMockResults(query);
                displaySearchResults(mockResults);
            }
        }
        
        function getMockResults(query) {
            const allResults = [
                { type: 'playlist', name: 'Ma Playlist Chill', description: '12 pistes • Créée par vous', id: 1 },
                { type: 'playlist', name: 'Workout Mix', description: '8 pistes • Créée par vous', id: 2 }
            ];
            
            return allResults.filter(result => 
                result.name.toLowerCase().includes(query.toLowerCase())
            );
        }
        
        function displaySearchResults(results) {
            if (!results || results.length === 0) {
                searchResults.innerHTML = '<div class="search-result-item">Aucun résultat trouvé</div>';
                return;
            }
            
            searchResults.innerHTML = results.map(result => `
                <div class="search-result-item" onclick="handleSearchResult('${result.type}', ${result.id})">
                    <div class="result-icon">
                        ${result.type === 'playlist'}
                    </div>
                    <div class="result-info">
                        <h4>${result.name}</h4>
                        <p>${result.description}</p>
                    </div>
                </div>
            `).join('');
        }
        
        function hideSearchResults() {
            searchResults.style.opacity = '0';
            searchResults.style.visibility = 'hidden';
            searchResults.style.transform = 'translateY(-10px)';
        }
    }
});

function handleSearchResult(type, id) {
    if (type === 'playlist') {
        window.location.href = `?action=display-playlist&id=${id}`;
    } else {
        alert(`Piste ${id} - Fonctionnalité à venir`);
    }
    
    const searchResults = document.getElementById('search-results');
    if (searchResults) {
        searchResults.style.opacity = '0';
        searchResults.style.visibility = 'hidden';
        searchResults.style.transform = 'translateY(-10px)';
    }
}