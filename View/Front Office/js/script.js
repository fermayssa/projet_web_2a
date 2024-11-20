function afficherContenu() {
    const select=document.getElementById('categorieSelect');
    const categorie=select.value;
    const contenuDiv=document.getElementById('contenuCategorie');
    
    if (categorie==='desserts') {
        contenuDiv.innerHTML = `
            <h3>Desserts</h3>
            <p><strong>Chef:</strong> Chef Taysir Ksouri</p>
            <div class="video-list">
                <h4>Vidéos :</h4>
                <div class="video-item">
                    <video width="320" height="240" controls>
                        <source src="videos/desserts_video1.mp4" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                    <p>Baklava Tutorial</p>
                </div>
            </div>
        `;
    } else if (categorie==='plats') {
        contenuDiv.innerHTML=`
            <h3>Plats Principaux</h3>
            <p><strong>Chef:</strong> Chef Rafik Tlatli</p>
            <div class="video-list">
                <h4>Vidéos :</h4>
                <div class="video-item">
                    <video width="320" height="240" controls>
                        <source src="videos/plats_video1.mp4" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                    <p>Couscous Tutorial</p>
                </div>
            </div>
        `;
    }
    else if(categorie==='Boissons'){
        contenuDiv.innerHTML=`
            <h3>Boissons</h3>
            <p><strong>Chef:</strong> Chef Wafik Belaid</p>
            <div class="video-list">
                <h4>Vidéos :</h4>
                <div class="video-item">
                    <video width="320" height="240" controls>
                        <source src="videos/boissons_video1.mp4" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                    <p>Tunisian Mint Tea</p>
                </div>
            </div>
        `;
    }
    else if(categorie==='Entrees'){
        contenuDiv.innerHTML=`
            <h3>Entrées</h3>
            <p><strong>Chef:</strong> Chef Wafik Belaid</p>
            <div class="video-list">
                <h4>Vidéos :</h4>
                <div class="video-item">
                    <video width="320" height="240" controls>
                        <source src="videos/entrees_video1.mp4" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                    <p>Mechouia Salad</p>
                </div>
            </div>
        `;
    }
    else{
        contenuDiv.innerHTML="<p>Veuillez choisir une catégorie.</p>";
    }
}
