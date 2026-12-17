class Chart1 extends AbstractMap{
  constructor(info,csv,chart){ super(info,csv,chart,"ENTIDADES DE NATURALEZA COOP",null,null,'geo',false); }
}

class Display extends AbstractDisplay{
  constructor(){ super(['corechart'],[Chart1]); }
}
