<style type="text/css">
.page {
  width: 100%;
  height: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
}

.marvel-device .screen {
  text-align: left;
}

.screen-container {
  height: 100%;
}

/* Status Bar */

.status-bar {
  height: 25px;
  /*background: #004e45;*/
  background: var(--LookAndFeel);
  text-align: center;
  color: #fff;
  font-size: 14px;
  padding: 0 8px;
}

.status-bar:after {
  content: "";
  display: table;
  clear: both;
}

.status-bar div {
  float: right;
  position: relative;
  top: 50%;
  transform: translateY(-50%);
  margin: 0 0 0 8px;
  font-weight: 600;
}

/* Chat */

.chat {
  height: calc(100% - 69px);
}

.chat-container {
  height: 100%;
}

/* User Bar */

.user-bar {
  height: 55px;
  /*background: #005e54;*/
  background: #efa47f;
  color: #fff;
  padding: 0 8px;
  font-size: 24px;
  position: relative;
  z-index: 1;
}

.user-bar:after {
  content: "";
  display: table;
  clear: both;
}

.user-bar div {
  float: left;
  transform: translateY(-50%);
  position: relative;
  top: 50%;
}

.user-bar .actions {
  float: right;
  margin: 0 0 0 20px;
}

.user-bar .actions.more {
  margin: 0 12px 0 32px;
}

.user-bar .actions.attachment {
  margin: 0 0 0 30px;
}

.user-bar .actions.attachment i {
  display: block;
  transform: rotate(-45deg);
}

.user-bar .avatar {
  margin: 0 0 0 5px;
  width: 36px;
  height: 36px;
}

.user-bar .avatar img {
  border-radius: 50%;
  box-shadow: 0 1px 0 rgba(255, 255, 255, 0.1);
  display: block;
  width: 100%;
}

.user-bar .name {
  font-size: 17px;
  font-weight: 600;
  text-overflow: ellipsis;
  letter-spacing: 0.3px;
  margin: 0 0 0 8px;
  overflow: hidden;
  white-space: nowrap;
  width: 170px;
}

.user-bar .status {
  display: block;
  font-size: 13px;
  font-weight: 400;
  letter-spacing: 0;
}

/* Conversation */

.conversation {
  height: calc(100% - 12px);
  position: relative;
  background: #efe7dd url("<?=$app->getImage('whatsapp_bg.jpg');?>") repeat;
  z-index: 0;
}

.conversation ::-webkit-scrollbar {
  transition: all .5s;
  width: 5px;
  height: 1px;
  z-index: 10;
}

.conversation ::-webkit-scrollbar-track {
  background: transparent;
}

.conversation ::-webkit-scrollbar-thumb {
  background: #b3ada7;
}

.conversation .conversation-container {
  height: calc(100% - 68px);
  box-shadow: inset 0 10px 10px -10px #000000;
  overflow-x: hidden;
  padding: 0 16px;
  margin-bottom: 5px;
}

.conversation .conversation-container:after {
  content: "";
  display: table;
  clear: both;
}

/* Messages */

.message {
  color: #000;
  clear: both;
  line-height: 18px;
  font-size: 15px;
  padding: 8px;
  position: relative;
  margin: 8px 0;
  max-width: 85%;
  word-wrap: break-word;
  z-index: -1;
}

.message:after {
  position: absolute;
  content: "";
  width: 0;
  height: 0;
  border-style: solid;
}

.metadata {
  display: inline-block;
  float: right;
  padding: 0 0 0 7px;
  position: relative;
  bottom: -4px;
}

.metadata .time {
  color: rgba(0, 0, 0, .45);
  font-size: 11px;
  display: inline-block;
}

.metadata .tick {
  display: inline-block;
  margin-left: 2px;
  position: relative;
  top: 4px;
  height: 16px;
  width: 16px;
}

.metadata .tick svg {
  position: absolute;
  transition: .5s ease-in-out;
}

.metadata .tick svg:first-child {
  -webkit-backface-visibility: hidden;
          backface-visibility: hidden;
  -webkit-transform: perspective(800px) rotateY(180deg);
          transform: perspective(800px) rotateY(180deg);
}

.metadata .tick svg:last-child {
  -webkit-backface-visibility: hidden;
          backface-visibility: hidden;
  -webkit-transform: perspective(800px) rotateY(0deg);
          transform: perspective(800px) rotateY(0deg);
}

.metadata .tick-animation svg:first-child {
  -webkit-transform: perspective(800px) rotateY(0);
          transform: perspective(800px) rotateY(0);
}

.metadata .tick-animation svg:last-child {
  -webkit-transform: perspective(800px) rotateY(-179.9deg);
          transform: perspective(800px) rotateY(-179.9deg);
}

.message:first-child {
  margin: 16px 0 8px;
}

.message.received {
  background: #fff;
  border-radius: 0px 5px 5px 5px;
  float: left;
}

.message.received .metadata {
  padding: 0 0 0 16px;
}

.message.received:after {
  border-width: 0px 10px 10px 0;
  border-color: transparent #fff transparent transparent;
  top: 0;
  left: -10px;
}

.message.sent {
  background: #e1ffc7;
  border-radius: 5px 0px 5px 5px;
  float: right;
}

.message.sent:after {
  border-width: 0px 0 10px 10px;
  border-color: transparent transparent transparent #e1ffc7;
  top: 0;
  right: -10px;
}

/* Compose */

.conversation-compose {
  display: flex;
  flex-direction: row;
  align-items: flex-end;
  overflow: hidden;
  height: 50px;
  width: 100%;
  z-index: 2;
}

.conversation-compose div,
.conversation-compose input {
  background: #fff;
  height: 100%;
}

.conversation-compose .emoji {
  display: flex;
  align-items: center;
  justify-content: center;
  background: white;
  border-radius: 5px 0 0 5px;
  flex: 0 0 auto;
  margin-left: 8px;
  width: 48px;
}

.conversation-compose .input-msg {
  border: 0;
  flex: 1 1 auto;
  font-size: 16px;
  margin: 0;
  outline: none;
  min-width: 50px;
}

.conversation-compose .photo {
  flex: 0 0 auto;
  border-radius: 0 0 5px 0;
  text-align: center;
  position: relative;
  width: 48px;
}

.conversation-compose .photo:after {
  border-width: 0px 0 10px 10px;
  border-color: transparent transparent transparent #fff;
  border-style: solid;
  position: absolute;
  width: 0;
  height: 0;
  content: "";
  top: 0;
  right: -10px;
}

.conversation-compose .photo i {
  display: block;
  color: #7d8488;
  font-size: 24px;
  transform: translate(-50%, -50%);
  position: relative;
  top: 50%;
  left: 50%;
}

.conversation-compose .send {
  background: transparent;
  border: 0;
  cursor: pointer;
  flex: 0 0 auto;
  margin-left: 8px;
  margin-right: 8px;
  padding: 0;
  position: relative;
  outline: none;
}

.conversation-compose .send .circle {
  /*background: #008a7c;*/
  background: var(--LookAndFeel);
  border-radius: 50%;
  color: #fff;
  position: relative;
  width: 48px;
  height: 48px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.conversation-compose .send .circle i {
  font-size: 24px;
  margin-left: 5px;
}

/* Small Screens */

@media (max-width: 768px) {
  .marvel-device.nexus5 {
    border-radius: 0;
    flex: none;
    padding: 0;
    max-width: none;
    overflow: hidden;
    height: 100%;
    width: 100%;
  }

  .marvel-device > .screen .chat {
    visibility: visible;
  }

  .marvel-device {
    visibility: hidden;
  }

  .marvel-device .status-bar {
    display: none;
  }

  .screen-container {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
  }

  .conversation {
    height: calc(100vh - 55px);
  }
  .conversation .conversation-container {
    height: calc(100vh - 120px);
  }
}
</style>

<!-- About Start -->
<div class="container-xxl py-5" style="padding-top: 5px !important;margin-top: 40px;">
    <div class="container">
        <div class="row g-5 align-items-start">
            
            <?php if (sizeof($this->viewMsg)>0){ ?>
                <div class="col-lg-12 col-md-12 col-sm-12 col-md-12">
                    <div class="alert alert-<?=$this->viewMsg['level']?> alert-dismissible fade show" role="alert">
                        <?php if ($this->viewMsg['level']=='info'){ ?> <strong><span class="fa fa-info-circle"></span> Information : </strong> <?php } ?>
                        <?php if ($this->viewMsg['level']=='warning'){ ?> <strong><span class="fa fa-warning"></span> Attention : </strong> <?php } ?>
                        <?php if ($this->viewMsg['level']=='success'){ ?> <strong><span class="fa fa-check-circle"></span> Succès : </strong> <?php } ?>
                        <?php if ($this->viewMsg['level']=='error'){ ?> <strong><span class="fa fa-stop-circle"></span> Erreur : </strong> <?php } ?>
                        <?=$this->viewMsg['message']?>
                    </div>
                </div>
            <?php } ?>
            
            <div class="col-lg-3 col-md-3 col-sm-3 col-md-12" style="vertical-align: top;margin-top: 15px;">
                
                <?php if (sizeof($this->Annonce)>0){ ?>
                    <div class="property-item rounded overflow-hidden">
                        <div class="position-relative overflow-hidden">
                            <a href="<?=$app->getLink('immobiliers','details-annonce',array('RParam'=>array($this->Annonce[0]->ann_ident)))?>">
                                <img class="img-fluid" src="<?=(!empty($this->Annonce[0]->ann_image) ? $app->getImage($this->Annonce[0]->ann_image) : $app->getImage($this->Annonce[0]->typ_image))?>" alt="">
                            </a>
                            <div class="bg-white rounded-top position-absolute start-0 bottom-0 mx-4 pt-1 px-3" style="color:var(--LookAndFeel);">
                                <?=$this->Annonce[0]->typ_libelle?>
                            </div>
                        </div>
                        <div class="p-4 pb-0 align-items-end" style="border: 1px solid #f7dbcd;border-top:none;font-size: 10pt !important;min-height: 160px;">
                            <h6 class="mb-3" style="color:var(--LookAndFeel);">
                                <?=$this->Annonce[0]->ann_montant_max?> FCFA
                            </h6>
                            <a class="d-block h5 mb-2" href="<?=$app->getLink('immobiliers','details-annonce',array('RParam'=>array($this->Annonce[0]->ann_ident)))?>" style="font-size: 12pt !important;">
                                <?=$this->Annonce[0]->ann_libelle?>
                            </a>
                            <p style="font-size: 10pt !important;line-height: 20px;">
                                <i class="fa fa-map-marker-alt me-2" style="color:var(--LookAndFeel);"></i>
                                <a href="<?=$app->getLink('immobiliers','resultas-recherches',array('RParam'=>array('regionId'=>$this->Annonce[0]->ann_region)))?>"><?=$this->Annonce[0]->reg_libelle?></a> - 
                                <a href="<?=$app->getLink('immobiliers','resultas-recherches',array('RParam'=>array('villeId'=>$this->Annonce[0]->ann_ville)))?>"><?=$this->Annonce[0]->vil_libelle?></a> - 
                                <a href="<?=$app->getLink('immobiliers','resultas-recherches',array('RParam'=>array('quartierId'=>$this->Annonce[0]->ann_quartier)))?>"><?=$this->Annonce[0]->qua_libelle?></a>
                            </p>
                        </div>
                        <div class="d-flex" style="background: #f7dbcd;border-top:1px solid var(--LookAndFeel);padding-left:5px;padding-right:5px;">
                            <small class="flex-fill text-center py-2" style="margin-right: 5px;"> 
                                <a class="btn btn-default btn-outline-light"  id="telAnnonceur<?=$this->Annonce[0]->ann_region==0 ? '_' : ''?>" style="border:1px solid var(--LookAndFeel);text-align: center;height: 25px;padding-top:0px;width: 100%;" data-bs-toggle="tooltip" data-bs-placement="top" title="Appeler l'annonceur"> 
                                    <i class="bi bi-telephone-forward-fill fw-normal" style="color:var(--LookAndFeel);"></i> 
                                </a> 
                            </small>
                            <small class="flex-fill text-center py-2"> 
                                <a href="<?=$app->getLink('immobiliers','emvoyer-message-email',array('PParam'=>array($this->Annonce[0]->ann_ident)));?>" class="btn btn-default btn-outline-light" style="border:1px solid var(--LookAndFeel);text-align: center;height: 25px;padding-top:0px;width: 100%;" data-bs-toggle="tooltip" data-bs-placement="top" title="Envoyer un message"> 
                                    <i class="bi bi-envelope" style="color:var(--LookAndFeel);"></i> 
                                </a> 
                            </small>
                        </div>
                    </div>
                <?php } ?>
                
                <a class="btn py-3 px-5 mt-3" href="https://wa.me/<?=$this->FContacts->Whatsapp?>?text=test" target="_blank" style="background:var(--LookAndFeel);color:white;width: 100%;">
                    <span class="bi bi-whatsapp"> Whatsapp direct</span>
                </a>

            </div>
            
            <div class="col-lg-9 col-md-9 col-sm-9 col-xs-12" style="border:0px solid #000;margin-top: 15px;">
                <div class="page">
                    <div class="marvel-device nexus5" style="width: 100%;">
                        <div class="top-bar"></div>
                        <div class="sleep"></div>
                        <div class="volume"></div>
                        <div class="camera"></div>
                        <div class="screen">
                            <div class="screen-container">
                                <div class="status-bar">
                                    <span class="bi bi-whatsapp"> Whatsapp intégré</span>
                                    <!--div class="time"></div>
                                    <div class="battery">
                                        <i class="zmdi zmdi-battery"></i>
                                    </div>
                                    <div class="network">
                                        <i class="zmdi zmdi-network"></i>
                                    </div>
                                    <div class="wifi">
                                        <i class="zmdi zmdi-wifi-alt-2"></i>
                                    </div>
                                    <div class="star">
                                        <i class="zmdi zmdi-star"></i>
                                    </div-->
                                </div>
                                <div class="chat">
                                    <div class="chat-container">
                                        <div class="user-bar">
                                            <div class="back">
                                                <i class="zmdi zmdi-arrow-left"></i>
                                            </div>
                                            <div class="avatar">
                                                <img src="<?=$app->getImage('avatar.png');?>" alt="Avatar">
                                            </div>
                                            <div class="name">
                                                <span>Boubane-services</span>
                                                <span class="status">En ligne</span>
                                            </div>
                                            <div class="actions more">
                                                <i class="zmdi zmdi-more-vert"></i>
                                            </div>
                                            <div class="actions attachment">
                                                <i class="zmdi zmdi-attachment-alt"></i>
                                            </div>
                                            <div class="actions">
                                                <i class="zmdi zmdi-phone"></i>
                                            </div>
                                        </div>
                                        <div class="conversation" style="padding-bottom: 5px;">
                                            <div class="conversation-container" id="messagesList" style="min-height: 330px;overflow: scroll;">
                                                <div class="message received">
                                                    Bonjour cher utilisateur, bienvenu dans notre site web, que pouvons-nous faire pour vous aider ?
                                                    <span class="metadata"><span class="time"></span></span>
                                                </div>
                                                <?php foreach ($this->Messages as $key=>$value){ ?>
                                                    <?php if($value->wha_from=='SRV') {?>
                                                        <div class="message received">
                                                            <?=$value->wha_message?>
                                                            <span class="metadata"><span class="time"></span></span>
                                                        </div>
                                                    <?php } ?>
                                                    <?php if($value->wha_from=='CLI') {?>
                                                        <div class="message sent">
                                                            <?=$value->wha_message?>
                                                            <span class="metadata">
                                                                <span class="time"></span><span class="tick"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="15" id="msg-dblcheck-ack" x="2063" y="2076"><path d="M15.01 3.316l-.478-.372a.365.365 0 0 0-.51.063L8.666 9.88a.32.32 0 0 1-.484.032l-.358-.325a.32.32 0 0 0-.484.032l-.378.48a.418.418 0 0 0 .036.54l1.32 1.267a.32.32 0 0 0 .484-.034l6.272-8.048a.366.366 0 0 0-.064-.512zm-4.1 0l-.478-.372a.365.365 0 0 0-.51.063L4.566 9.88a.32.32 0 0 1-.484.032L1.892 7.77a.366.366 0 0 0-.516.005l-.423.433a.364.364 0 0 0 .006.514l3.255 3.185a.32.32 0 0 0 .484-.033l6.272-8.048a.365.365 0 0 0-.063-.51z" fill="#4fc3f7"/></svg></span>
                                                            </span>
                                                        </div>
                                                    <?php } ?>
                                                <?php } ?>
                                                <!--div class="message received">
                                                    Bonjour cher utilisateur, bienvenu dans notre site web, que pouvons-nous faire pour vous aider ?
                                                    <span class="metadata"><span class="time"></span></span>
                                                </div>
                                                <div class="message sent">
                                                    No I wasn't.
                                                    <span class="metadata">
                                                        <span class="time"></span><span class="tick"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="15" id="msg-dblcheck-ack" x="2063" y="2076"><path d="M15.01 3.316l-.478-.372a.365.365 0 0 0-.51.063L8.666 9.88a.32.32 0 0 1-.484.032l-.358-.325a.32.32 0 0 0-.484.032l-.378.48a.418.418 0 0 0 .036.54l1.32 1.267a.32.32 0 0 0 .484-.034l6.272-8.048a.366.366 0 0 0-.064-.512zm-4.1 0l-.478-.372a.365.365 0 0 0-.51.063L4.566 9.88a.32.32 0 0 1-.484.032L1.892 7.77a.366.366 0 0 0-.516.005l-.423.433a.364.364 0 0 0 .006.514l3.255 3.185a.32.32 0 0 0 .484-.033l6.272-8.048a.365.365 0 0 0-.063-.51z" fill="#4fc3f7"/></svg></span>
                                                    </span>
                                                </div-->
                                            </div>
                                            <form class="conversation-compose" style="bottom: 0;" method="post">
                                                <input type="hidden" name="formName" value="UserMessages"/>
                                                <input type="hidden" name="formId" value="1"/>
                                                <div class="emoji">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" id="smiley" x="3147" y="3209"><path fill-rule="evenodd" clip-rule="evenodd" d="M9.153 11.603c.795 0 1.44-.88 1.44-1.962s-.645-1.96-1.44-1.96c-.795 0-1.44.88-1.44 1.96s.645 1.965 1.44 1.965zM5.95 12.965c-.027-.307-.132 5.218 6.062 5.55 6.066-.25 6.066-5.55 6.066-5.55-6.078 1.416-12.13 0-12.13 0zm11.362 1.108s-.67 1.96-5.05 1.96c-3.506 0-5.39-1.165-5.608-1.96 0 0 5.912 1.055 10.658 0zM11.804 1.01C5.61 1.01.978 6.034.978 12.23s4.826 10.76 11.02 10.76S23.02 18.424 23.02 12.23c0-6.197-5.02-11.22-11.216-11.22zM12 21.355c-5.273 0-9.38-3.886-9.38-9.16 0-5.272 3.94-9.547 9.214-9.547a9.548 9.548 0 0 1 9.548 9.548c0 5.272-4.11 9.16-9.382 9.16zm3.108-9.75c.795 0 1.44-.88 1.44-1.963s-.645-1.96-1.44-1.96c-.795 0-1.44.878-1.44 1.96s.645 1.963 1.44 1.963z" fill="#7d8489"/></svg>
                                                </div>
                                                <input class="input-msg" name="msg" placeholder="Saisir votre message" autocomplete="off" autofocus/>
                                                <div class="photo">
                                                    <i class="zmdi zmdi-camera"></i>
                                                </div>
                                                <button class="send">
                                                    <div class="circle">
                                                        <i class="bi bi-send-plus-fill"></i>
                                                    </div>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
</div>
