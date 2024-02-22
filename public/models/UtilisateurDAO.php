<?php

require_once(PATH_MODELS.'DAO.php');

//retourne un Utilisateur ou nul
class UtilisateurDAO extends DAO
{
  public function getUser($login){
    $res = $this->queryRow('SELECT * FROM Utilisateur WHERE login = ?', array($login));
    if($res)
    {
      require_once(PATH_ENTITY.'Utilisateur.php');
      return new Utilisateur($res['login'], $res['mot'], $res['nbRepet']);
    }
    else return null;     
	
  }
}
