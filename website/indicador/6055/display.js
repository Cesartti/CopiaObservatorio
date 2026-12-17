class Chart1 extends AbstractChart{
  getOptions(info){ return { width: '100%', allowHtml: false, page: 'enable', pageSize: 25 }; }
  getType(div){ return new google.visualization.Table(div); }
}

class Chart2 extends AbstractChart{
  getOptions(info){ return { width: '100%', allowHtml: false, page: 'enable', pageSize: 25 }; }
  getType(div){ return new google.visualization.Table(div); }
}

class Display extends AbstractDisplay{
  constructor(){ super(['corechart','table'],[Chart1,Chart2]); }
}
