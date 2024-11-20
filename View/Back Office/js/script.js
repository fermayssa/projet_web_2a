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


document.addEventListener("DOMContentLoaded", function() {
    function verif(){
        let i=0;
        let ch=document.getElementById("description").value;
        for(i;ch.length>i;i++){
            if(!((ch[i]>="a" && ch[i]<="z") || (ch[i]>="A" && ch[i]<="Z") || (ch[i]==" ") || (ch[i]>="à" && ch[i]<="ÿ"))){
                return false;
            }
        }
        return true;
    }

    function formulaire(event) {
        event.preventDefault();
        
        let titre=document.getElementById("titre").value;
        let description=document.getElementById("description").value;
        let url=document.getElementById("url").value;
        let date=new Date(document.getElementById("date_creation").value);
        let today=new Date();
        let r1=document.getElementById("result1");
        let r2=document.getElementById("result2");
        let r3=document.getElementById("result3");
        let r4=document.getElementById("result4");

        if(titre.length<3){
            r1.innerHTML="Le titre doit contenir au moins 3 caractères.";
            r1.style.color="red";
        }
        else{
            r1.innerHTML="Succès";
            r1.style.color="green";
        }

        if(description.length<10 || !verif(description)){
            r2.innerHTML="La description doit contenir au moins 10 caractères, des lettres et des espaces.";
            r2.style.color="red";
        }
        else{
            r2.innerHTML="Succès";
            r2.style.color="green";
        }

        if(url.length<1){
            r3.innerHTML="Veuillez entrer une URL valide.";
            r3.style.color="red";
        }
        else{
            r3.innerHTML="Succès";
            r3.style.color="green";
        }

        if(date>today){
            r4.innerHTML="La date doit être valide et ne peut pas être dans le futur.";
            r4.style.color="red";
        }
        else{
            r4.innerHTML="Succès";
            r4.style.color="green";
        }

        if (titre.length>= 3 && description.length>=10 && verif(description) && url.length>=1 && date<=today) {
            document.getElementById("addGuide").submit();
        }
    }

    document.getElementById("addGuide").addEventListener("submit", formulaire);
});

