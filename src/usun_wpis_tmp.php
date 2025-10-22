<article class="wpis">
    <div class="wpis_nagłówek">
        <p class="foto_user"><img class="foto_user" src="data:image/jpeg;base64,<?php echo base64_encode($this->getFoto()); ?>"></p>
        <div class="wpis_user"><?php echo htmlspecialchars($this->getUser()); ?></div>
        <div class="wpis_data"><?php echo htmlspecialchars($this->getDate()); ?></div>
    </div>
    <div class="wpis_tresc" class="tresc" >
        <h4 class="hed"><?php echo htmlspecialchars($this->getTytul()); ?></h4>
        <p class="tresc" style="border-bottom: 0.5px solid #a6a6a6;"><?php echo nl2br(htmlspecialchars($this->getTresc())); ?></p>
            <div class="inlne">
                <form action="scripts/usun_wpis.php" method="post" style="display:inline;">
                    <input type="hidden" name="post_id" value="<?php echo htmlspecialchars($this->getId()); ?>"> 
                    <button type="submit" value="usuń" class="delete_but" name="submit">
                        <i class="icon-trash icon"></i>
                    </button>
                </form>
                <i class="icon-comment icon"><p class="ilosc_odp"><i>4</i></p></i>
            </div>
    </div>
</article>

