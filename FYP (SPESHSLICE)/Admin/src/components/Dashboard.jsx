import React from 'react';
import { Typography, Grid, Paper } from '@mui/material';
import GraphComponent from './GraphComponent';

const Dashboard = () => (
  <div className='md:px-32'>
    <Typography variant="h4" component="h1" gutterBottom>
      Dashboard
    </Typography>
    {/* <Grid container spacing={3}> */}
      <Grid item xs={12} md={6}>
        <Paper>
          <GraphComponent />
        </Paper>
      </Grid>
      {/* <Grid item xs={12} md={6}>
        <Paper>
          <Typography variant="h6" component="h2">
            Another Component
          </Typography>
        </Paper>
      </Grid> */}
    {/* </Grid> */}
  </div>
);

export default Dashboard;
