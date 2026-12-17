class Chart1 extends AbstractMap{
  constructor(info,csv,chart){ super(info,csv,chart,"Índice de cobertura (0-100)",null,null,'geo',false); }
}

class Display extends AbstractDisplay{
  constructor(){ super(['corechart'],[Chart1]); }
}
