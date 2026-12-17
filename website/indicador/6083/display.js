class Chart1 extends AbstractChart{
  getOptions(info){ return { width: '100%', allowHtml: false, page: 'enable', pageSize: 25 }; }
  getType(div){ return new google.visualization.Table(div); }
}

class Chart2 extends AbstractChart{
  getOptions(info){ return { hAxis:{title:info['horizontal']}, vAxis:{title:info['vertical']}, bar:{groupWidth:'70%'} }; }
  getType(div){ return new google.visualization.ColumnChart(div); }
}

class Chart3 extends AbstractMap{
  constructor(info,csv,chart){ super(info,csv,chart,"Percepción (1-5)",null,null,'geo',false); }
}

class Display extends AbstractDisplay{
  constructor(){ super(['corechart','table'],[Chart1,Chart2,Chart3]); }
}
