<?php
abstract class _Compte extends acVinCompte {  
	
    protected $gerant_interpro = null;
    
    public function getGecos() 
    {
      return ($this->exist('contrat') && preg_match('/^CONTRAT-[0-9]{11}$/', $this->contrat))? str_replace("CONTRAT-", "", $this->contrat) : "19700101001";
    }
	/**
     *
     * @param string $mot_de_passe 
     */
    public function setPasswordSSHA($mot_de_passe) {
        mt_srand((double)microtime()*1000000);
        $salt = pack("CCCC", mt_rand(), mt_rand(), mt_rand(), mt_rand());
        $hash = "{SSHA}" . base64_encode(pack("H*", sha1($mot_de_passe . $salt)) . $salt);
        $this->_set('mot_de_passe', $hash);
    }

    public function __toString() {

      return $this->login;
    }


    public function getGerantInterpro() {
        if(is_null($this->gerant_interpro)) {
            foreach($this->interpro as $interpro_id => $interpro) {
                $this->gerant_interpro = acCouchdbManager::getClient('Interpro')->find($interpro_id);
                break;
            }
        }

        return $this->gerant_interpro;
    }

    public function getInterproFacturable() {
        $interpro = $this->getGerantInterpro();
        if (!$interpro) {
            throw new Exception('Pas d\'interpro pour le compte '.$this->_id);
        }
        return $interpro->_id;
    }

		public function getCommentaire() { return null; }


    public function getDroitValue($droit) {
        return null;
    }
}
