<nav id="menu_gauche">
            <h1>🔍 Explorer</h1>
            <ul>
                <?php
                    $lesCategories = GestionBoutique::getLesCategories();
                    foreach ($lesCategories as $uneCategorie)
                    {   
                ?>
                    <li>
                        <a href=index.php?controleur=Produit&action=afficher&categorie=<?php echo $uneCategorie->libelle;?>> <?php echo $uneCategorie->libelle;?></a>
                    </li>
                <?php
                }
                ?> 
                <?php
                    $lesEcuries = GestionBoutique::getLesEcuries();
                    foreach ($lesEcuries as $uneEcurie)
                    {   
                ?>
                    <li>
                        <a href=index.php?controleur=Produit&action=afficher&ecurie=<?php echo $uneEcurie->nom;?>> <?php echo $uneEcurie->nom;?></a>
                    </li>
                <?php
                }
                ?> 
            </ul>
        </nav>
