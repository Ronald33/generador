<?php
class VentaItemController
{
    private $validator;
    private $dao;
    private $view;

    public function __construct()
    {
        $this->validator = Repository::getValidator();
        $this->dao = new VentaItemDAO();
        $this->view = Repository::getResponse();
    }

    public function get($id = null)
    {
        if($id)
        {
            $result = $this->dao->selectById($id);
            if($result) { $this->view->j200($result); }
            else { $this->view->j404(); }
        }
        else { $this->view->j200($this->dao->selectAll()); }
    }

    public function post()
    {
        $payload = Helper::getPayload();
        VentaItemHelper::fillValidator($this->validator, $payload);
        if($this->validator->hasErrors()) { $this->view->j400($this->validator->getInputsWithErrors()); }
        $ventaItem = VentaItemHelper::castToVentaItem($payload);
        if(!$this->dao->insert($ventaItem)) { $this->view->j500(); }
        $this->view->j201($ventaItem);
    }

    public function put($id = null)
    {
        if($id == null) { $this->view->j501(); }
        if(!$this->dao->selectById($id)) { $this->view->j404(); }

        $payload = Helper::getPayload();
        VentaItemHelper::fillValidator($this->validator, $payload, $id);
        if($this->validator->hasErrors()) { $this->view->j400($this->validator->getInputsWithErrors()); }
        $ventaItem = VentaItemHelper::castToVentaItem($payload, $id);
        $ventaItem->setId($id);
        if(!$this->dao->update($ventaItem)) { $this->view->j500(); }
        $this->view->j200($ventaItem);
    }

    public function delete($id = null)
    {
        if($id == null) { $this->view->j501(); }
        // if($id == 1) { $this->view->j423(); }
        if(!$this->dao->selectById($id)) { $this->view->j404(); }

        if(!$this->dao->delete($id)) { $this->view->j500(); }
        $this->view->j204();
    }
}