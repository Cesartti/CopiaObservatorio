class Chart1 extends AbstractChart{
  getOptions(info){ return { hAxis:{title:info['horizontal']}, vAxis:{title:info['vertical']}, bar:{groupWidth:'70%'} }; }
  getType(div){ return new google.visualization.ColumnChart(div); }
}

class Chart2 extends AbstractChart{
  getOptions(info){ return { hAxis:{title:info['horizontal']}, vAxis:{title:info['vertical']}, bar:{groupWidth:'70%'} }; }
  getType(div){ return new google.visualization.ColumnChart(div); }
}

class Chart3 extends AbstractChart{
  getOptions(info){ return { hAxis:{title:info['horizontal']}, vAxis:{title:info['vertical']}, bar:{groupWidth:'70%'} }; }
  getType(div){ return new google.visualization.ColumnChart(div); }
}

class Chart4 extends AbstractChart{
  getOptions(info){ return { hAxis:{title:info['horizontal']}, vAxis:{title:info['vertical']}, bar:{groupWidth:'70%'} }; }
  getType(div){ return new google.visualization.ColumnChart(div); }
}

class Chart5 extends AbstractChart{
  getOptions(info){ return { hAxis:{title:info['horizontal']}, vAxis:{title:info['vertical']}, bar:{groupWidth:'70%'} }; }
  getType(div){ return new google.visualization.ColumnChart(div); }
}

class Chart6 extends AbstractMap{
  constructor(info,csv,chart){ super(info,csv,chart,"Percepción de seguridad nocturna (1-5)",null,null,'geo',false); }
}

class Display extends AbstractDisplay{
  constructor(){ super(['corechart'],[Chart1,Chart2,Chart3,Chart4,Chart5,Chart6]); }
}
