
<article class="wpis">
                <div class="wpis_nagłówek">
                <p class="foto_user"><img class="foto_user" src="data:image/jpeg;base64,<?php echo base64_encode($this->getFoto()); ?>"></p>
                    <div class="wpis_user"><?php echo htmlspecialchars($this->getUser()); ?></div>
                    <div class="wpis_data"><?php echo htmlspecialchars($this->getCreateDate()); ?></div>
                </div>
                <div class="wpis_tresc">
                    <h4 class="hed"><?php echo htmlspecialchars($this->getTytul()); ?></h4>
                    <p class="tresc"><?php echo nl2br(htmlspecialchars($this->getTresc())); ?></p>
                    <div class="inlne">
                    <p><i class="icon-comment icon" onclick="Show()"></i>1</p>
                        <section class="coment_container">
                        <article class="coment">
                                <div class="com_l"><?php echo '<img src="data:image/jpeg;base64,' . base64_encode($_SESSION['userfoto']). '" class="foto_user">';?></div>
                                <div class="com_p" style="width: 100%;">
                                    <div><p><?php echo htmlspecialchars($_SESSION['username']); ?></p><p>dziśaj</p></div>
                                    <div><form action="#" method="post">
                                        <textarea name="text" id="" placeholder="Napisz komentarz..."></textarea>
                                        <button type="submit" ><i class="icon-paper-plane "></i></button>
                                    </form></div>
                                </div>
                            </article>
                
            </div>
                </div>
            </article>

<?php /* Wcześniejszy 


<article class="wpis">
                <div class="wpis_nagłówek">
                <p class="foto_user"><img class="foto_user" src="data:image/jpeg;base64,<?php echo base64_encode($this->getFoto()); ?>"></p>
                    <div class="wpis_user"><?php echo htmlspecialchars($this->getUser()); ?></div>
                    <div class="wpis_data"><?php echo htmlspecialchars($this->getCreateDate()); ?></div>
                </div>
                <div class="wpis_tresc">
                    <h4 class="hed"><?php echo htmlspecialchars($this->getTytul()); ?></h4>
                    <p class="tresc"><?php echo nl2br(htmlspecialchars($this->getTresc())); ?></p>
                    <div class="inlne">
                <form action="komentarze.php" method="post" style="display:inline;">
                    <input type="hidden" name="post_id" value="<?php echo htmlspecialchars($this->getID()) ;?>"> 
                    <input type="hidden" name="foto_user" value="<?php echo base64_encode($this->getFoto()); ?>">
                    <input type="hidden" name="username" value="<?php echo $this->getUser(); ?>">
                    <input type="hidden" name="data" value="<?php echo htmlspecialchars($this->getCreateDate()); ?>">
                    <input type="hidden" name="tytul" value="<?php echo htmlspecialchars($this->getTytul()); ?>">
                    <input type="hidden" name="tresc" value="<?php echo htmlspecialchars($this->getTresc()); ?>">
                    <button type="submit" value="komentarze" class="gtc_but" name="submit">
                    <i class="icon-comment icon"><p class="ilosc_odp"><i>4</i></p></i><button>Rozwiń</button>
                    </button>
                </form>
                
            </div>
                </div>
            </article>

*/ ?>
